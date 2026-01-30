// Validación de formularios
document.addEventListener('DOMContentLoaded', function() {
    
    // Mostrar alertas con auto-ocultamiento
    const alertas = document.querySelectorAll('.alerta');
    if (alertas.length > 0) {
        setTimeout(() => {
            alertas.forEach(alerta => {
                alerta.style.transition = 'opacity 0.5s';
                alerta.style.opacity = '0';
                setTimeout(() => alerta.remove(), 500);
            });
        }, 5000);
    }
    
    // Confirmación de eliminación
    const botonesEliminar = document.querySelectorAll('.btn-delete');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            if (!confirm('¿Estás seguro de que deseas eliminar este elemento?')) {
                e.preventDefault();
            }
        });
    });
    
    // Validar fechas futuras
    const inputsFecha = document.querySelectorAll('input[type="date"]');
    inputsFecha.forEach(input => {
        input.addEventListener('change', function() {
            const fechaSeleccionada = new Date(this.value);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            
            if (fechaSeleccionada < hoy) {
                alert('La fecha no puede ser anterior a hoy');
                this.value = '';
            }
        });
    });
    
    // Validación de campos requeridos
    const formularios = document.querySelectorAll('form');
    formularios.forEach(form => {
        form.addEventListener('submit', function(e) {
            const camposRequeridos = form.querySelectorAll('[required]');
            let valido = true;
            
            camposRequeridos.forEach(campo => {
                if (!campo.value.trim()) {
                    valido = false;
                    campo.style.borderColor = 'red';
                } else {
                    campo.style.borderColor = '';
                }
            });
            
            if (!valido) {
                e.preventDefault();
                alert('Por favor completa todos los campos requeridos');
            }
        });
    });
});

// Función para formatear números de teléfono
function formatearTelefono(input) {
    let valor = input.value.replace(/\D/g, '');
    if (valor.length > 10) {
        valor = valor.substring(0, 10);
    }
    input.value = valor;
}

// Función para capitalizar texto
function capitalizarTexto(input) {
    input.value = input.value.replace(/\b\w/g, l => l.toUpperCase());
}