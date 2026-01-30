document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-completar hora actual
    const inputHora = document.querySelector('input[type="time"]');
    if (inputHora && !inputHora.value) {
        const ahora = new Date();
        const hora = ahora.getHours().toString().padStart(2, '0');
        const minutos = ahora.getMinutes().toString().padStart(2, '0');
        inputHora.value = `${hora}:${minutos}`;
    }
    
    // Cargar clientes dinámicamente por zona (futuro)
    const selectZona = document.querySelector('select[name="id_zona"]');
    const selectCliente = document.querySelector('select[name="id_cliente"]');
    
    if (selectZona && selectCliente) {
        selectZona.addEventListener('change', function() {
            // Aquí se podría hacer una llamada AJAX para filtrar clientes
            console.log('Zona seleccionada:', this.value);
        });
    }
    
    // Validar que la fecha no sea pasada
    const inputFecha = document.querySelector('input[name="fecha"]');
    if (inputFecha) {
        const hoy = new Date().toISOString().split('T')[0];
        inputFecha.setAttribute('min', hoy);
    }
});

// Función para confirmar cambio de estado
function confirmarCambioEstado(idCita, nuevoEstado) {
    const mensaje = `¿Deseas cambiar el estado de la cita a "${nuevoEstado}"?`;
    if (confirm(mensaje)) {
        // Aquí se haría la llamada AJAX
        console.log(`Cambiando cita ${idCita} a ${nuevoEstado}`);
        return true;
    }
    return false;
}