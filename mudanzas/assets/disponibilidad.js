// disponibilidad.js
// Sistema de gestión de disponibilidad

// Variables globales
let mesCalendarioActual = new Date();
let fechaSeleccionadaTemp = null;
let bloqueosActivos = [];
let reservasExistentes = [];

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    cargarDatos();
    
    // Event listener para el formulario de bloqueo rápido
    document.getElementById('formBloqueoRapido').addEventListener('submit', function(e) {
        e.preventDefault();
        bloquearDiaCompleto();
    });
    
    // Event listeners para los checkboxes de franjas
    document.querySelectorAll('.franja-item input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            this.closest('.franja-item').classList.toggle('selected', this.checked);
        });
    });
});

// Cargar todos los datos necesarios (UNA SOLA LLAMADA)
async function cargarDatos() {
    try {
        // No filtrar por mes, traer TODO desde hoy en adelante
        const url = `api/obtener_datos_calendario.php`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success) {
            bloqueosActivos = data.bloqueos || [];
            reservasExistentes = data.reservas || [];
            
            console.log('✅ Datos cargados:', {
                bloqueos: bloqueosActivos.length,
                reservas: reservasExistentes.length
            });
        } else {
            console.error('❌ Error en respuesta:', data.message);
        }
        
        // Generar calendario y lista
        generarCalendario();
        actualizarListaBloqueos();
        
    } catch (error) {
        console.error('❌ Error al cargar datos:', error);
        mostrarNotificacion('Error al cargar los datos', 'error');
    }
}

// Generar el calendario
function generarCalendario() {
    const grid = document.getElementById('calendarioGrid');
    const mesActualTexto = document.getElementById('mesActual');
    
    const año = mesCalendarioActual.getFullYear();
    const mes = mesCalendarioActual.getMonth();
    
    // Actualizar título del mes
    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                   'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    mesActualTexto.textContent = `${meses[mes]} ${año}`;
    
    // Limpiar grid
    grid.innerHTML = '';
    
    // Añadir días de la semana
    const diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
    diasSemana.forEach(dia => {
        const diaSemanaEl = document.createElement('div');
        diaSemanaEl.className = 'dia-semana';
        diaSemanaEl.textContent = dia;
        grid.appendChild(diaSemanaEl);
    });
    
    // Obtener primer día del mes
    const primerDia = new Date(año, mes, 1).getDay();
    const diasEnMes = new Date(año, mes + 1, 0).getDate();
    
    // Ajustar para que Lunes sea el primer día
    const espaciosVacios = primerDia === 0 ? 6 : primerDia - 1;
    
    // Añadir espacios vacíos
    for (let i = 0; i < espaciosVacios; i++) {
        const espacioVacio = document.createElement('div');
        espacioVacio.className = 'dia-calendario vacio';
        grid.appendChild(espacioVacio);
    }
    
    // Fecha actual
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    
    // Añadir días del mes
    for (let dia = 1; dia <= diasEnMes; dia++) {
        const diaElemento = document.createElement('div');
        diaElemento.className = 'dia-calendario';
        diaElemento.textContent = dia;
        
        const fechaDia = new Date(año, mes, dia);
        fechaDia.setHours(0, 0, 0, 0);
        
        // Marcar día actual
        if (fechaDia.getTime() === hoy.getTime()) {
            diaElemento.classList.add('hoy');
        }
        
        // Verificar si es día pasado
        if (fechaDia < hoy) {
            diaElemento.classList.add('pasado');
        } else {
            const fechaStr = formatearFecha(fechaDia);
            const estadoDia = obtenerEstadoDia(fechaStr);
            
            // Aplicar clase según estado
            diaElemento.classList.add(estadoDia);
            
            // Agregar tooltip con información
            diaElemento.title = obtenerTooltipDia(fechaStr);
            
            // Hacer clickeable si no está completamente bloqueado
            if (estadoDia !== 'bloqueado-completo') {
                diaElemento.style.cursor = 'pointer';
                diaElemento.onclick = () => abrirModalFranjas(fechaDia);
            }
        }
        
        grid.appendChild(diaElemento);
    }
}

// Obtener el estado de un día
function obtenerEstadoDia(fechaStr) {
    // Verificar si tiene reservas
    const reservasDelDia = reservasExistentes.filter(r => r.fecha === fechaStr);
    const tieneReservas = reservasDelDia.length > 0;
    
    // Verificar bloqueos
    const bloqueosDelDia = bloqueosActivos.filter(b => b.fecha === fechaStr);
    
    if (bloqueosDelDia.length === 0) {
        return tieneReservas ? 'con-reserva' : 'disponible';
    }
    
    // Verificar si está completamente bloqueado
    const tieneDiaCompleto = bloqueosDelDia.some(b => b.tipo_bloqueo === 'dia_completo');
    
    if (tieneDiaCompleto) {
        return 'bloqueado-completo';
    }
    
    // Si tiene algunas franjas bloqueadas
    if (bloqueosDelDia.length > 0) {
        return 'bloqueado-parcial';
    }
    
    return tieneReservas ? 'con-reserva' : 'disponible';
}

// Obtener información de tooltip para un día
function obtenerTooltipDia(fechaStr) {
    const reservas = reservasExistentes.filter(r => r.fecha === fechaStr);
    const bloqueos = bloqueosActivos.filter(b => b.fecha === fechaStr);
    
    let texto = '';
    
    if (reservas.length > 0) {
        texto += `📅 Reservas: ${reservas.length}\n`;
        reservas.forEach(r => {
            texto += `  • ${r.hora} - ${r.cliente}\n`;
        });
    }
    
    if (bloqueos.length > 0) {
        const diaCompleto = bloqueos.some(b => b.tipo_bloqueo === 'dia_completo');
        if (diaCompleto) {
            texto += `🚫 Día completo bloqueado\n`;
        } else {
            texto += `⚠️ ${bloqueos.length} franjas bloqueadas\n`;
        }
    }
    
    return texto || 'Día disponible';
}

// Cambiar mes del calendario
function cambiarMes(direccion) {
    mesCalendarioActual.setMonth(mesCalendarioActual.getMonth() + direccion);
    
    // Recargar datos para asegurar que estén actualizados
    cargarDatos();
}

// Abrir modal para seleccionar franjas
function abrirModalFranjas(fecha) {
    fechaSeleccionadaTemp = fecha;
    
    const fechaStr = formatearFecha(fecha);
    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const fechaFormateada = fecha.toLocaleDateString('es-ES', opciones);
    
    document.getElementById('fechaModal').textContent = fechaFormateada;
    
    // Resetear checkboxes
    document.querySelectorAll('.franja-item input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = false;
        checkbox.disabled = false;
        const item = checkbox.closest('.franja-item');
        item.classList.remove('selected', 'con-reserva');
        item.style.opacity = '1';
    });
    
    // Marcar franjas ya bloqueadas
    const bloqueosDelDia = bloqueosActivos.filter(b => 
        b.fecha === fechaStr && b.tipo_bloqueo === 'franja_horaria'
    );
    
    bloqueosDelDia.forEach(bloqueo => {
        const checkbox = document.querySelector(`.franja-item input[value="${bloqueo.franja_horaria}"]`);
        if (checkbox) {
            checkbox.checked = true;
            checkbox.closest('.franja-item').classList.add('selected');
        }
    });
    
    // Marcar franjas con reservas (NO se pueden bloquear)
    const reservasDelDia = reservasExistentes.filter(r => r.fecha === fechaStr);
    
    reservasDelDia.forEach(reserva => {
        const checkbox = document.querySelector(`.franja-item input[value="${reserva.hora}"]`);
        if (checkbox) {
            checkbox.disabled = true;
            const item = checkbox.closest('.franja-item');
            item.classList.add('con-reserva');
            item.style.opacity = '0.6';
            item.title = `⚠️ Ya hay reserva: ${reserva.cliente}`;
        }
    });
    
    // Mostrar modal
    document.getElementById('modalFranjas').classList.add('active');
}

// Cerrar modal
function cerrarModal() {
    document.getElementById('modalFranjas').classList.remove('active');
    fechaSeleccionadaTemp = null;
}

// Bloquear día completo
async function bloquearDiaCompleto() {
    const fecha = document.getElementById('fechaBloqueo').value;
    const motivo = document.getElementById('motivoBloqueo').value;
    
    if (!fecha) {
        mostrarNotificacion('Por favor selecciona una fecha', 'error');
        return;
    }
    
    try {
        const response = await fetch('api/guardar_bloqueo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                fecha: fecha,
                tipo: 'dia_completo',
                motivo: motivo
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarNotificacion('Día bloqueado correctamente', 'success');
            document.getElementById('fechaBloqueo').value = '';
            cargarDatos();
        } else {
            mostrarNotificacion(data.message || 'Error al bloquear el día', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarNotificacion('Error al procesar la solicitud', 'error');
    }
}

// Guardar franjas seleccionadas
async function guardarFranjas() {
    if (!fechaSeleccionadaTemp) return;
    
    const fechaStr = formatearFecha(fechaSeleccionadaTemp);
    const motivo = document.getElementById('motivoFranja').value;
    
    // Obtener franjas seleccionadas
    const franjasSeleccionadas = [];
    document.querySelectorAll('.franja-item input[type="checkbox"]:checked').forEach(checkbox => {
        franjasSeleccionadas.push(checkbox.value);
    });
    
    if (franjasSeleccionadas.length === 0) {
        mostrarNotificacion('Selecciona al menos una franja horaria', 'error');
        return;
    }
    
    try {
        const response = await fetch('api/guardar_bloqueo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                fecha: fechaStr,
                tipo: 'franja_horaria',
                franjas: franjasSeleccionadas,
                motivo: motivo
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarNotificacion('Franjas bloqueadas correctamente', 'success');
            cerrarModal();
            cargarDatos();
        } else {
            mostrarNotificacion(data.message || 'Error al bloquear las franjas', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarNotificacion('Error al procesar la solicitud', 'error');
    }
}

// Eliminar bloqueo
async function eliminarBloqueo(id) {
    if (!confirm('¿Estás seguro de eliminar este bloqueo?')) {
        return;
    }
    
    try {
        const response = await fetch('api/eliminar_bloqueo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarNotificacion('Bloqueo eliminado correctamente', 'success');
            cargarDatos();
        } else {
            mostrarNotificacion(data.message || 'Error al eliminar el bloqueo', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarNotificacion('Error al procesar la solicitud', 'error');
    }
}

// Actualizar lista de bloqueos
function actualizarListaBloqueos() {
    const lista = document.getElementById('listaBloqueos');
    
    if (bloqueosActivos.length === 0) {
        lista.innerHTML = '<p style="text-align: center; color: var(--text-light); padding: 20px;">No hay bloqueos activos</p>';
        return;
    }
    
    // Agrupar bloqueos por fecha
    const bloqueosAgrupados = {};
    bloqueosActivos.forEach(bloqueo => {
        if (!bloqueosAgrupados[bloqueo.fecha]) {
            bloqueosAgrupados[bloqueo.fecha] = [];
        }
        bloqueosAgrupados[bloqueo.fecha].push(bloqueo);
    });
    
    // Generar HTML
    let html = '';
    Object.keys(bloqueosAgrupados).sort().forEach(fecha => {
        const bloqueosDelDia = bloqueosAgrupados[fecha];
        const fechaObj = new Date(fecha + 'T00:00:00');
        const fechaFormateada = fechaObj.toLocaleDateString('es-ES', { 
            day: '2-digit', 
            month: 'short', 
            year: 'numeric' 
        });
        
        bloqueosDelDia.forEach(bloqueo => {
            const esDiaCompleto = bloqueo.tipo_bloqueo === 'dia_completo';
            const horarioTexto = esDiaCompleto ? 'Día completo' : `${bloqueo.franja_horaria} - ${obtenerHoraFin(bloqueo.franja_horaria)}`;
            const icono = esDiaCompleto ? '🚫' : '⚠️';
            
            html += `
                <div class="bloqueo-item">
                    <div class="bloqueo-info">
                        <h5>${icono} ${fechaFormateada}</h5>
                        <p>${horarioTexto} • ${bloqueo.motivo || 'Sin motivo'}</p>
                    </div>
                    <button class="btn-eliminar" onclick="eliminarBloqueo(${bloqueo.id})" title="Eliminar bloqueo">
                        ❌
                    </button>
                </div>
            `;
        });
    });
    
    lista.innerHTML = html;
}

// Obtener hora de fin de una franja
function obtenerHoraFin(horaInicio) {
    const horas = {
        '08:00': '10:00',
        '10:00': '12:00',
        '12:00': '14:00',
        '14:00': '16:00',
        '16:00': '18:00',
        '18:00': '20:00'
    };
    return horas[horaInicio] || '';
}

// Formatear fecha a YYYY-MM-DD
function formatearFecha(fecha) {
    const año = fecha.getFullYear();
    const mes = String(fecha.getMonth() + 1).padStart(2, '0');
    const dia = String(fecha.getDate()).padStart(2, '0');
    return `${año}-${mes}-${dia}`;
}

// Mostrar notificación
function mostrarNotificacion(mensaje, tipo = 'info') {
    const notif = document.getElementById('notificacion');
    const texto = document.getElementById('notificacionTexto');
    
    texto.textContent = mensaje;
    notif.className = `notificacion ${tipo}`;
    notif.style.display = 'flex';
    
    setTimeout(() => {
        notif.style.display = 'none';
    }, 3000);
}

// Cerrar modal al hacer clic fuera
document.addEventListener('click', function(e) {
    const modal = document.getElementById('modalFranjas');
    if (e.target === modal) {
        cerrarModal();
    }
});

// Cerrar modal con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modalFranjas');
        if (modal.classList.contains('active')) {
            cerrarModal();
        }
    }
});