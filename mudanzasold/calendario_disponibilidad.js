// calendario_disponibilidad.js

let mesActual = new Date().getMonth() + 1;
let anioActual = new Date().getFullYear();
let reservasDelMes = {};

// Nombres de meses en español
const nombresMeses = [
    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

// Nombres de días en español
const nombresDias = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

// Función para abrir el modal
function abrirModalCalendario() {
    const modal = document.getElementById('modalCalendario');
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Evitar scroll del body
        cargarCalendario(mesActual, anioActual);
    }
}

// Función para cerrar el modal
function cerrarModalCalendario() {
    const modal = document.getElementById('modalCalendario');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restaurar scroll
    }
}

// Cargar reservas del mes desde el servidor
function cargarCalendario(mes, anio) {
    const calendarioBody = document.getElementById('calendarioBody');
    calendarioBody.innerHTML = '<div class="calendario-loading">Cargando calendario</div>';
    
    // Actualizar título
    document.getElementById('mesAnioActual').textContent = nombresMeses[mes - 1] + ' ' + anio;
    
    // Hacer petición AJAX
    fetch(`obtener_reservas_mes.php?mes=${mes}&anio=${anio}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                calendarioBody.innerHTML = '<div class="calendario-loading">Error al cargar datos</div>';
                return;
            }
            
            reservasDelMes = data.reservas;
            mesActual = data.mes;
            anioActual = data.anio;
            
            renderizarCalendario(mes, anio);
        })
        .catch(error => {
            console.error('Error al cargar calendario:', error);
            calendarioBody.innerHTML = '<div class="calendario-loading">Error de conexión</div>';
        });
}

// Renderizar el calendario
function renderizarCalendario(mes, anio) {
    const calendarioBody = document.getElementById('calendarioBody');
    calendarioBody.innerHTML = '';
    
    // Crear encabezados de días
    nombresDias.forEach(dia => {
        const diaHeader = document.createElement('div');
        diaHeader.className = 'calendario-dia-semana';
        diaHeader.textContent = dia;
        calendarioBody.appendChild(diaHeader);
    });
    
    // Calcular primer día del mes (0 = Domingo, 1 = Lunes, etc.)
    const primerDia = new Date(anio, mes - 1, 1).getDay();
    
    // Calcular días en el mes
    const diasEnMes = new Date(anio, mes, 0).getDate();
    
    // Fecha actual para comparar
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    
    // Agregar días vacíos al inicio
    for (let i = 0; i < primerDia; i++) {
        const diaVacio = document.createElement('div');
        diaVacio.className = 'calendario-dia dia-vacio';
        calendarioBody.appendChild(diaVacio);
    }
    
    // Agregar días del mes
    for (let dia = 1; dia <= diasEnMes; dia++) {
        const fechaDia = new Date(anio, mes - 1, dia);
        const fechaStr = `${anio}-${String(mes).padStart(2, '0')}-${String(dia).padStart(2, '0')}`;
        
        const diaDiv = document.createElement('div');
        diaDiv.className = 'calendario-dia';
        
        // Determinar estado del día
        const reserva = reservasDelMes[fechaStr];
        const esPasado = fechaDia < hoy;
        
        if (esPasado) {
            diaDiv.classList.add('dia-pasado');
        } else if (reserva) {
            const totalReservas = reserva.total;
            if (totalReservas >= 3) {
                diaDiv.classList.add('dia-completo');
            } else {
                diaDiv.classList.add('dia-parcial');
            }
            
            // Crear tooltip con detalles
            const tooltip = document.createElement('div');
            tooltip.className = 'dia-tooltip';
            
            let tooltipHTML = `<strong>${dia} de ${nombresMeses[mes - 1]}</strong><br>`;
            tooltipHTML += `<hr style="margin: 5px 0; border: 1px solid rgba(255,255,255,0.3);">`;
            tooltipHTML += `Franjas ocupadas:<br>`;
            
            reserva.horas.forEach(horaInfo => {
                // Extraer la hora del formato "HH:MM (estado)"
                const match = horaInfo.match(/(\d{2}:\d{2})/);
                if (match) {
                    const horaInicio = match[1];
                    const hora = parseInt(horaInicio.split(':')[0]);
                    const horaFin = `${(hora + 2).toString().padStart(2, '0')}:00`;
                    const estado = horaInfo.match(/\(([^)]+)\)/)[1];
                    tooltipHTML += `• ${horaInicio} - ${horaFin} (${estado})<br>`;
                } else {
                    tooltipHTML += `• ${horaInfo}<br>`;
                }
            });
            
            tooltip.innerHTML = tooltipHTML;
            diaDiv.appendChild(tooltip);
            
        } else {
            diaDiv.classList.add('dia-disponible');
        }
        
        // Número del día
        const diaNumero = document.createElement('div');
        diaNumero.className = 'calendario-dia-numero';
        diaNumero.textContent = dia;
        diaDiv.appendChild(diaNumero);
        
        calendarioBody.appendChild(diaDiv);
    }
}

// Cambiar al mes anterior
function mesAnterior() {
    mesActual--;
    if (mesActual < 1) {
        mesActual = 12;
        anioActual--;
    }
    cargarCalendario(mesActual, anioActual);
}

// Cambiar al mes siguiente
function mesSiguiente() {
    mesActual++;
    if (mesActual > 12) {
        mesActual = 1;
        anioActual++;
    }
    cargarCalendario(mesActual, anioActual);
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Crear el modal si no existe
    if (!document.getElementById('modalCalendario')) {
        crearModalCalendario();
    }
    
    // Event listener para cerrar al hacer clic fuera del modal
    window.onclick = function(event) {
        const modal = document.getElementById('modalCalendario');
        if (event.target === modal) {
            cerrarModalCalendario();
        }
    }
    
    // Event listener para la tecla ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            cerrarModalCalendario();
        }
    });
});

// Función para crear el HTML del modal
function crearModalCalendario() {
    const modalHTML = `
        <div id="modalCalendario" class="modal-calendario">
            <div class="modal-contenido">
                <div class="modal-header">
                    <h2>📅 Calendario de Disponibilidad</h2>
                    <button class="btn-cerrar-modal" onclick="cerrarModalCalendario()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="calendario-nav">
                        <button class="btn-nav-mes" onclick="mesAnterior()">◀ Anterior</button>
                        <div class="calendario-mes-anio" id="mesAnioActual"></div>
                        <button class="btn-nav-mes" onclick="mesSiguiente()">Siguiente ▶</button>
                    </div>
                    
                    <div class="calendario-leyenda">
                        <div class="leyenda-item">
                            <div class="leyenda-color leyenda-disponible"></div>
                            <span>Disponible (0 reservas)</span>
                        </div>
                        <div class="leyenda-item">
                            <div class="leyenda-color leyenda-ocupado"></div>
                            <span>Parcialmente ocupado (1-2 reservas)</span>
                        </div>
                        <div class="leyenda-item">
                            <div class="leyenda-color leyenda-completo"></div>
                            <span>Completo (3 reservas)</span>
                        </div>
                    </div>
                    
                    <div class="calendario-grid" id="calendarioBody">
                        <!-- El calendario se genera aquí dinámicamente -->
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}