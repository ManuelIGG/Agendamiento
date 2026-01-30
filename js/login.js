document.addEventListener('DOMContentLoaded', function() {
    
    const form = document.querySelector('.login-form');
    const correoInput = form.querySelector('input[name="correo"]');
    const contrasenaInput = form.querySelector('input[name="contrasena"]');
    
    // Validación del formulario
    form.addEventListener('submit', function(e) {
        let valido = true;
        
        // Validar correo
        if (!correoInput.value || !validarEmail(correoInput.value)) {
            mostrarError(correoInput, 'Ingresa un correo válido');
            valido = false;
        } else {
            limpiarError(correoInput);
        }
        
        // Validar contraseña
        if (!contrasenaInput.value || contrasenaInput.value.length < 4) {
            mostrarError(contrasenaInput, 'La contraseña debe tener al menos 4 caracteres');
            valido = false;
        } else {
            limpiarError(contrasenaInput);
        }
        
        if (!valido) {
            e.preventDefault();
        }
    });
    
    // Funciones auxiliares
    function validarEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    function mostrarError(input, mensaje) {
        input.style.borderColor = '#e74c3c';
        
        let errorDiv = input.parentElement.querySelector('.error-mensaje');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-mensaje';
            errorDiv.style.color = '#e74c3c';
            errorDiv.style.fontSize = '12px';
            errorDiv.style.marginTop = '5px';
            input.parentElement.appendChild(errorDiv);
        }
        errorDiv.textContent = mensaje;
    }
    
    function limpiarError(input) {
        input.style.borderColor = '#ecf0f1';
        const errorDiv = input.parentElement.querySelector('.error-mensaje');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
});