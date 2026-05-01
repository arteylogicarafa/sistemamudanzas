// validacion_reservas.js
// Script para validar disponibilidad de horarios en tiempo real y hacer obligatoria la selección

// Variable para controlar si el horario es válido
let horarioDisponible = false;

// Variable global para verificar si se ha seleccionado una fecha desde el calendario
window.fechaSeleccionadaValida = false;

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
            
            // Habilitar botón siguiente solo si también se ha seleccionado desde el calendario
            if (btnSiguiente && window.fechaSeleccionadaValida) {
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
    const btnSiguiente = document.querySelector('button[name="siguiente"]');
    
    // IMPORTANTE: Deshabilitar el botón siguiente al cargar la página
    if (btnSiguiente) {
        btnSiguiente.disabled = true;
        btnSiguiente.style.opacity = '0.5';
        btnSiguiente.style.cursor = 'not-allowed';
        btnSiguiente.title = 'Debes seleccionar una fecha y hora desde el calendario';
    }
    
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
    
    // Interceptar el envío del formulario para verificar
    if (formulario) {
        formulario.addEventListener('submit', function(e) {
            // Verificar que se haya seleccionado una fecha desde el calendario
            if (!window.fechaSeleccionadaValida) {
                e.preventDefault();
                e.stopPropagation();
                mostrarNotificacion('⚠️ Debes seleccionar una fecha y hora desde el calendario antes de continuar', 'error');
                
                // Mostrar alerta visual adicional
                const alertaFecha = document.getElementById('alertaFecha');
                if (alertaFecha) {
                    alertaFecha.style.display = 'block';
                    alertaFecha.style.animation = 'pulse 0.5s ease-in-out 3';
                }
                
                return false;
            }
            
            // Verificar que el horario esté disponible
            if (!horarioDisponible && fechaInput.value && horaInput.value) {
                e.preventDefault();
                e.stopPropagation();
                mostrarNotificacion('⚠️ El horario seleccionado no está disponible. Por favor, elige otro.', 'warning');
                return false;
            }
            
            // Si todo está bien, permitir el envío
            return true;
        }, true); // Usar capture para que se ejecute antes
    }
    
    // Agregar evento al botón "Seleccionar fecha" para mostrar el modal
    const btnSeleccionarFecha = document.querySelector('.btn-seleccionar-fecha');
    if (btnSeleccionarFecha) {
        btnSeleccionarFecha.addEventListener('click', function(e) {
            e.preventDefault();
            if (typeof abrirModalCalendario === 'function') {
                abrirModalCalendario();
            }
        });
    }
});

// Función auxiliar para validar que los campos estén completos
function validarCamposFechaHora() {
    const fechaInput = document.getElementById('fecha_mudanza');
    const horaInput = document.getElementById('hora_mudanza');
    const btnSiguiente = document.querySelector('button[name="siguiente"]');
    
    if (fechaInput && horaInput && btnSiguiente) {
        const tieneFecha = fechaInput.value.trim() !== '';
        const tieneHora = horaInput.value.trim() !== '';
        
        // Solo habilitar si tiene fecha, hora Y se seleccionó desde el calendario
        if (tieneFecha && tieneHora && window.fechaSeleccionadaValida && horarioDisponible) {
            btnSiguiente.disabled = false;
            btnSiguiente.style.opacity = '1';
            btnSiguiente.style.cursor = 'pointer';
        } else {
            btnSiguiente.disabled = true;
            btnSiguiente.style.opacity = '0.5';
            btnSiguiente.style.cursor = 'not-allowed';
        }
    }
}

// Llamar a esta función periódicamente para mantener el estado actualizado
setInterval(validarCamposFechaHora, 500);