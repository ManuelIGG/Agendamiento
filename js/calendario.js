document.addEventListener('DOMContentLoaded', function() {
    
    // Agregar funcionalidad de clic en días del calendario
    const diasCelda = document.querySelectorAll('.dia-celda');
    
    diasCelda.forEach(celda => {
        celda.addEventListener('click', function(e) {
            if (!e.target.classList.contains('cita-mini')) {
                // Redirigir a crear cita con la fecha seleccionada
                const diaNumero = this.querySelector('.dia-numero').textContent;
                const urlParams = new URLSearchParams(window.location.search);
                const mes = urlParams.get('mes') || new Date().getMonth() + 1;
                const anio = urlParams.get('anio') || new Date().getFullYear();
                
                const fecha = `${anio}-${mes.toString().padStart(2, '0')}-${diaNumero.padStart(2, '0')}`;
                window.location.href = `crear-cita.php?fecha=${fecha}`;
            }
        });
    });
    
    // Agregar funcionalidad de clic en citas
    const citasMini = document.querySelectorAll('.cita-mini');
    
    citasMini.forEach(cita => {
        cita.addEventListener('click', function(e) {
            e.stopPropagation();
            // Aquí se podría mostrar un modal con los detalles de la cita
            alert('Funcionalidad de detalle de cita');
        });
    });
});
