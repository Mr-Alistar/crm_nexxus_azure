import { validarEmail, validarPassword } from '../utils.js';

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('loginForm');
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    const passwordInput = document.getElementById('password');
    const contenedor = document.getElementById('container-errores');
    const toggleButton = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('toggleIcon');


    window.mostrarError = function (mensaje) {
        if (!contenedor) return;

        contenedor.innerHTML = '';


        const alerta = document.createElement('div');

        alerta.className = "alert alert-danger py-2 mb-3 small fw-bold animated-fade";
        alerta.style = "border-radius: 10px; border: none; background-color: rgba(220, 53, 69, 0.1); color: #dc3545;";

        alerta.innerHTML = `
            <ul class="mb-0" style="list-style: none; padding-left: 0;">
                <li><i class="bi bi-exclamation-triangle me-2"></i>${mensaje}</li>
            </ul>
        `;

        // Insertar en el contenedor
        contenedor.appendChild(alerta);

        // Programar el desvanecimiento (5 segundos de visibilidad + 0.6s de transición)
        setTimeout(() => {
            alerta.style.transition = "opacity 0.6s ease";
            alerta.style.opacity = "0";
            setTimeout(() => {
                alerta.remove();
            }, 600);
        }, 5000);
    };

    /**
     * 2. Procesar errores de Laravel almacenados en window.laravelErrors
     */
    if (window.laravelErrors && Array.isArray(window.laravelErrors)) {
        window.laravelErrors.forEach(error => {
            window.mostrarError(error);
        });
        // Limpiar para evitar duplicados en re-renderizados de SPA o similares
        window.laravelErrors = null;
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            
             document.getElementById('loader-overlay').style.display = 'flex';
            const emailValue = document.getElementById('email').value;
            const passwordValue = document.getElementById('password').value;

            // Validación de Email
            const errorEmail = validarEmail(emailValue);

           
            if (errorEmail) {
                event.preventDefault();
                window.mostrarError(errorEmail);
                  document.getElementById('loader-overlay').style.display = 'none';
                return;
            }


            const errorPass = validarPassword(passwordValue);
            if (errorPass) {
                event.preventDefault();
                window.mostrarError(errorPass);
                document.getElementById('loader-overlay').style.display = 'none';
                return;
            }
        });
    }


    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function (event) {
           document.getElementById('loader-overlay').style.display = 'flex';
            const emailValue = document.getElementById('userEmail').value;

            const errorEmail = validarEmail(emailValue);
             
            console.log(errorEmail);
            if (errorEmail) {
                event.preventDefault();
                window.mostrarError(errorEmail);
                document.getElementById('loader-overlay').style.display = 'none';
                return;
            }
       
        })

    }




    /**
     * 4. Lógica para mostrar/ocultar contraseña
     */
    if (toggleButton && passwordInput) {
        toggleButton.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            // Cambiar iconos de Bootstrap
            if (toggleIcon) {
                toggleIcon.classList.toggle('bi-eye');
                toggleIcon.classList.toggle('bi-eye-slash');
            }
        });
    }
});