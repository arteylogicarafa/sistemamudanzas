// validacion_reservas.js
// Script para validar disponibilidad de horarios en tiempo real

// Variable para controlar si el horario es válido
let horarioDisponible = false;

// Función para verificar disponibilidad
function verificarDisponibilidad() {
    const fechaInput = document.getElementById('fecha_mudanza');
    const horaInput = document.getElementById('hora_mudanza');
    const btnSiguiente = document.querySelector('button[name="siguiente"]');
    
    const fecha = fechaInput.value;
    const hora = horaInput.value;
    
    // Si no hay fecha u hora, no verificar
    if (!fecha || !hora) {
        return;
    }
    
    // Mostrar mensaje de verificación
    mostrarNotificacion('🔍 Verificando disponibilidad...', 'info');
    
    // Hacer petición AJAX
    fetch('verificar_disponibilidad.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'fecha=' + encodeURIComponent(fecha) + '&hora=' + encodeURIComponent(hora)
    })
    .then(response => response.json())
    .then(data => {
        if (data.disponible) {
            // Horario disponible
            horarioDisponible = true;
            mostrarNotificacion(data.mensaje, 'success');
            
            // Habilitar botón siguiente
            if (btnSiguiente) {
                btnSiguiente.disabled = false;
                btnSiguiente.style.opacity = '1';
                btnSiguiente.style.cursor = 'pointer';
            }
            
            // Marcar campos como válidos
            fechaInput.style.borderColor = '#4caf50';
            horaInput.style.borderColor = '#4caf50';
            
        } else {
            // Horario NO disponible
            horarioDisponible = false;
            mostrarNotificacion(data.mensaje, 'error');
            
            // Deshabilitar botón siguiente
            if (btnSiguiente) {
                btnSiguiente.disabled = true;
                btnSiguiente.style.opacity = '0.5';
                btnSiguiente.style.cursor = 'not-allowed';
            }
            
            // Marcar campos como inválidos
            fechaInput.style.borderColor = '#e92828';
            horaInput.style.borderColor = '#e92828';
        }
    })
    .catch(error => {
        console.error('Error al verificar disponibilidad:', error);
        mostrarNotificacion('❌ Error al verificar disponibilidad. Intenta nuevamente.', 'error');
        horarioDisponible = false;
    });
}

// Ejecutar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    const fechaInput = document.getElementById('fecha_mudanza');
    const horaInput = document.getElementById('hora_mudanza');
    const formulario = document.getElementById('formMudanza');
    
    // Verificar disponibilidad cuando cambie la fecha
    if (fechaInput) {
        fechaInput.addEventListener('change', function() {
            // Esperar un momento para que se procese el cambio
            setTimeout(verificarDisponibilidad, 300);
        });
    }
    
    // Verificar disponibilidad cuando cambie la hora
    if (horaInput) {
        horaInput.addEventListener('change', function() {
            // Esperar un momento para que se procese el cambio
            setTimeout(verificarDisponibilidad, 300);
        });
    }
    
    // Interceptar el envío del formulario para verificar una última vez
    if (formulario) {
        const submitOriginal = formulario.onsubmit;
        
        formulario.addEventListener('submit', function(e) {
            if (!horarioDisponible && fechaInput.value && horaInput.value) {
                e.preventDefault();
                mostrarNotificacion('⚠️ Por favor selecciona un horario disponible antes de continuar', 'warning');
                return false;
            }
        }, true); // Usar capture para que se ejecute antes
    }
});
