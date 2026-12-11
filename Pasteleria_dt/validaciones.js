document.addEventListener('DOMContentLoaded', function () {
    function mostrarError(input, mensaje) {
        const contenedor = input.closest('.campo');
        const aviso = contenedor ? contenedor.querySelector('.error-msg') : null;
        input.classList.toggle('error', Boolean(mensaje));
        input.classList.toggle('ok', !mensaje && input.value.trim() !== '');
        if (aviso) aviso.textContent = mensaje;
        return !mensaje;
    }

    const formularioRegistro = document.getElementById('formRegistro');
    if (formularioRegistro) {
        const reglas = {
            nombre: value => value.length >= 2 && value.length <= 50 && !/\d/.test(value) ? '' : 'Ingresá un nombre válido (2 a 50 caracteres, sin números).',
            apellido: value => value.length >= 2 && value.length <= 50 && !/\d/.test(value) ? '' : 'Ingresá un apellido válido (2 a 50 caracteres, sin números).',
            email: value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ? '' : 'Ingresá un correo electrónico válido.',
            username: value => value.length >= 4 && value.length <= 20 && !/\s/.test(value) ? '' : 'Usá entre 4 y 20 caracteres, sin espacios.',
            password: value => value.length >= 8 ? '' : 'La contraseña debe tener al menos 8 caracteres.',
            telefono: value => value === '' || /^[0-9+() -]{8,20}$/.test(value) ? '' : 'Revisá el número de teléfono.'
        };

        Object.keys(reglas).forEach(function (id) {
            const input = document.getElementById(id);
            if (!input) return;
            const validar = function () { mostrarError(input, reglas[id](input.value.trim())); };
            input.addEventListener('blur', validar);
            input.addEventListener('input', validar);
        });

        formularioRegistro.addEventListener('submit', function (evento) {
            let correcto = true;
            Object.keys(reglas).forEach(function (id) {
                const input = document.getElementById(id);
                if (input && !mostrarError(input, reglas[id](input.value.trim()))) correcto = false;
            });

            const password = document.getElementById('password');
            const password2 = document.getElementById('password2');
            if (password.value !== password2.value) {
                mostrarError(password2, 'Las contraseñas no coinciden.');
                correcto = false;
            } else {
                mostrarError(password2, '');
            }

            const terminos = document.getElementById('terminos');
            const errorTerminos = document.getElementById('error-terminos');
            if (!terminos.checked) {
                errorTerminos.textContent = 'Tenés que aceptar los términos y condiciones.';
                correcto = false;
            } else {
                errorTerminos.textContent = '';
            }
            if (!correcto) evento.preventDefault();
        });
    }

    const formularioLogin = document.getElementById('formLogin');
    if (formularioLogin) {
        formularioLogin.addEventListener('submit', function (evento) {
            let correcto = true;
            ['usuario', 'password'].forEach(function (id) {
                const input = document.getElementById(id);
                const mensaje = input.value.trim() === '' ? 'Este campo es obligatorio.' : '';
                if (!mostrarError(input, mensaje)) correcto = false;
            });
            if (!correcto) evento.preventDefault();
        });
    }
});
