@props(['name', 'length' => 5])


<div class="otp-wrapper">
    <div class="d-flex gap-2 justify-content-center" id="otp-container-{{ $name }}">
        @for ($i = 0; $i < $length; $i++)
            <input type="text" maxlength="1" class="form-control text-center fw-bold fs-4 otp-field"
                style="width: 45px; height: 55px; border: 2px solid #ced4da; border-radius: 8px;"
                data-index="{{ $i }}" inputmode="numeric">
        @endfor
    </div>
    {{-- Este es el input oculto que realmente se envía al controlador --}}
    <input type="hidden" name="{{ $name }}" id="hidden-{{ $name }}">
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById("otp-container-{{ $name }}");
        const inputs = container.querySelectorAll('.otp-field');
        const hiddenInput = document.getElementById("hidden-{{ $name }}");

        inputs.forEach((input, index) => {
            // Al escribir un carácter
            input.addEventListener('input', (e) => {
                const value = e.target.value;

                // Si es un número o letra (según lo que esperes)
                if (value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateHiddenValue();
            });

            // Al presionar teclas especiales (Borrar)
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    if (!input.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                }
            });

            // Soporte para pegar el código completo (Ctrl+V)
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const data = e.clipboardData.getData('text').slice(0, inputs.length);
                data.split('').forEach((char, i) => {
                    if (inputs[i]) inputs[i].value = char;
                });
                updateHiddenValue();
                // Poner foco en el último input lleno o el siguiente
                const nextIndex = data.length < inputs.length ? data.length : inputs.length - 1;
                inputs[nextIndex].focus();
            });
        });

        function updateHiddenValue() {
            let token = "";
            inputs.forEach(input => {
                token += input.value;
            });
            hiddenInput.value = token;
        }
    });
</script>
<style>
    .otp-wrapper {
        width: 100%;
        max-width: 450px; /* Un poco más ancho para dar aire */
        margin: 0 auto;
    }

    .otp-container-flex {
        display: flex;
        gap: 12px; /* Aumentamos un poco el espacio entre recuadros */
        justify-content: center;
        width: 100%;
    }

    .otp-field {
        flex: 1;
        /* AJUSTE DE PROPORCIÓN: Más alto que ancho */
        height: 70px; 
        min-width: 0;
        
        text-align: center;
        font-weight: 600;
        font-size: 1.6rem;
        
        /* BORDES: Más redondeados para quitar lo "cuadrado" */
        border: 2px solid #e2e8f0;
        border-radius: 12px; 
        
        background-color: #ffffff;
        caret-color: transparent;
        transition: all 0.2s ease-in-out;
    }

    .otp-field:focus {
        outline: none;
        border-color: var(--crm-principal) !important;
        /* EFECTO DE PROFUNDIDAD: Sutil sombra al seleccionar */
        box-shadow: 0 4px 6px -1px rgba(20, 163, 142, 0.1), 0 2px 4px -1px rgba(20, 163, 142, 0.06) !important;
        background-color: #fff;
        transform: translateY(-2px); /* Pequeña elevación al enfocar */
    }
</style>