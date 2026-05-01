// calendario_disponibilidad.js - Modificado con opción de "no tengo fecha determinada"
// Actualizado para leer bloqueos desde BD (cotizaciones estado='bloqueado_admin')

// Variables globales para almacenar las reservas y bloqueos
let reservasExistentes = [];
let bloqueosExistentes = [];

// Función para abrir el modal del calendario
function abrirModalCalendario() {
    // Crear el modal si no existe
    if (!document.getElementById('modalCalendario')) {
        crearModalCalendario();
    }
    
    // Mostrar el modal
    const modal = document.getElementById('modalCalendario');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Cargar reservas y generar calendario
    cargarReservasYGenerarCalendario();
}

// Función para crear el modal del calendario
function crearModalCalendario() {
    const modalHTML = `
        <div id="modalCalendario" class="modal-calendario">
            <div class="modal-contenido">
                <div class="modal-header">
                    <h2>📅 Selecciona Fecha y Hora de Mudanza</h2>
                    <button class="btn-cerrar" onclick="cerrarModalCalendario()">✕</button>
                </div>
                
                <div class="modal-body">
                    <div class="calendario-controles">
                        <button class="btn-mes" onclick="cambiarMes(-1)">‹</button>
                        <h3 id="mesActual"></h3>
                        <button class="btn-mes" onclick="cambiarMes(1)">›</button>
                    </div>
                    
                    <div class="calendario-grid" id="calendarioGrid">
                        <!-- El calendario se generará aquí -->
                    </div>
                    
                    <!-- Nueva opción: No tengo fecha determinada -->
                    <div class="opcion-sin-fecha" style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border: 1px solid #e0e0e0;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px;">
                            <input type="checkbox" id="checkSinFecha" onchange="toggleSinFecha()" style="width: 18px; height: 18px; cursor: pointer;">
                            <span style="font-weight: 500;">📋 No tengo fecha de mudanza determinada</span>
                        </label>
                        <p style="margin: 8px 0 0 28px; font-size: 12px; color: #666; line-height: 1.4;">
                            Si no tienes una fecha específica, se seleccionará la fecha de hoy
                        </p>
                    </div>
                    
                    <div class="selector-hora" id="selectorHora" style="display: none;">
                        <h4>⏰ Selecciona la franja horaria</h4>
                        <p class="fecha-seleccionada-display" id="fechaSeleccionadaDisplay"></p>
                        
                        <div class="horarios-grid">
                            <button class="btn-horario" onclick="seleccionarHora('08:00')">
                                <span class="hora-inicio">8:00</span>
                                <span class="hora-fin">10:00</span>
                            </button>
                            <button class="btn-horario" onclick="seleccionarHora('10:00')">
                                <span class="hora-inicio">10:00</span>
                                <span class="hora-fin">12:00</span>
                            </button>
                            <button class="btn-horario" onclick="seleccionarHora('12:00')">
                                <span class="hora-inicio">12:00</span>
                                <span class="hora-fin">14:00</span>
                            </button>
                            <button class="btn-horario" onclick="seleccionarHora('14:00')">
                                <span class="hora-inicio">14:00</span>
                                <span class="hora-fin">16:00</span>
                            </button>
                            <button class="btn-horario" onclick="seleccionarHora('16:00')">
                                <span class="hora-inicio">16:00</span>
                                <span class="hora-fin">18:00</span>
                            </button>
                            <button class="btn-horario" onclick="seleccionarHora('18:00')">
                                <span class="hora-inicio">18:00</span>
                                <span class="hora-fin">20:00</span>
                            </button>
                        </div>
                        
                        <button class="btn-volver" onclick="volverACalendario()">
                            ← Volver al calendario
                        </button>
                    </div>
                    
                    <div class="leyenda-calendario">
                        <div class="leyenda-item">
                            <span class="indicador disponible"></span>
                            <span>Disponible</span>
                        </div>

                        <div class="leyenda-item">
                            <span class="indicador reservado"></span>
                            <span>Reservado</span>
                        </div>
                        <div class="leyenda-item">
                            <span class="indicador pasado"></span>
                            <span>No disponible</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Variable para almacenar el mes actual del calendario
let mesCalendarioActual = new Date();
let fechaSeleccionadaTemp = null;

// Función para manejar el checkbox "Sin fecha determinada"
function toggleSinFecha() {
    const checkbox = document.getElementById('checkSinFecha');
    
    if (checkbox.checked) {
        // Seleccionar la fecha actual
        const hoy = new Date();
        seleccionarFecha(hoy);
        
        // Opcional: mostrar mensaje
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion('📅 Se ha seleccionado la fecha de hoy', 'info');
        }
    } else {
        // Si desmarca, volver al calendario
        volverACalendario();
    }
}

// Función para cerrar el modal
function cerrarModalCalendario() {
    const modal = document.getElementById('modalCalendario');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    
    // Resetear vista
    document.getElementById('calendarioGrid').style.display = 'grid';
    document.getElementById('selectorHora').style.display = 'none';
    
    // Desmarcar checkbox si estaba marcado
    const checkbox = document.getElementById('checkSinFecha');
    if (checkbox) {
        checkbox.checked = false;
    }
    
    fechaSeleccionadaTemp = null;
}

// Función para cambiar de mes
function cambiarMes(direccion) {
    mesCalendarioActual.setMonth(mesCalendarioActual.getMonth() + direccion);
    generarCalendario();
}

// Función para cargar las reservas y generar el calendario
async function cargarReservasYGenerarCalendario() {
    // FORZAR carga con timeout para evitar errores previos
    setTimeout(async function() {
        try {
            console.log('🔵 INICIANDO carga forzada...');
            
            // Cargar reservas
            const responseReservas = await fetch('obtener_reservas_mes.php');
            const dataReservas = await responseReservas.json();
            
            if (dataReservas.success) {
                reservasExistentes = dataReservas.reservas;
                console.log('📋 Reservas cargadas:', reservasExistentes.length);
            }
            
            // Cargar bloqueos
            const responseBloqueos = await fetch('api/obtener_bloqueos_publico.php');
            const dataBloqueos = await responseBloqueos.json();
            
            console.log('📦 Respuesta bloqueos:', dataBloqueos);
            
            if (dataBloqueos.success) {
                bloqueosExistentes = dataBloqueos.bloqueos || [];
                console.log('✅ Bloqueos cargados:', bloqueosExistentes.length);
                console.log('📊 Primer bloqueo:', bloqueosExistentes[0]);
            } else {
                console.error('❌ API dice success=false');
            }
            
            generarCalendario();
            
        } catch (error) {
            console.error('❌ Error en carga:', error);
            console.error('Stack:', error.stack);
            generarCalendario();
        }
    }, 500); // Esperar medio segundo para que otros scripts terminen
}

// Función para verificar si una fecha está en el rango de poca disponibilidad
function esFechaPocaDisponibilidad(fecha) {
    const fechaActual = new Date();
    fechaActual.setHours(0, 0, 0, 0);
    
    // Fecha límite: 26 de diciembre de 2025
    const fechaLimite = new Date('2025-12-26');
    fechaLimite.setHours(23, 59, 59, 999);
    
    const fechaComparar = new Date(fecha);
    fechaComparar.setHours(0, 0, 0, 0);
    
    // Verificar si está entre hoy y el 26 de diciembre
    return fechaComparar >= fechaActual && fechaComparar <= fechaLimite;
}

// Función para verificar si una fecha está bloqueada completamente (6 franjas)
function esFechaBloqueadaCompleta(fecha) {
    const fechaStr = formatearFecha(fecha);
    
    // Contar cuántas franjas están bloqueadas para esta fecha
    const bloqueosDelDia = bloqueosExistentes.filter(b => b.fecha === fechaStr);
    
    console.log(`📅 Verificando ${fechaStr}: ${bloqueosDelDia.length} bloqueos`);
    
    // Si tiene 6 franjas bloqueadas, el día está completamente bloqueado
    return bloqueosDelDia.length >= 6;
}

// Función para generar el calendario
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
    
    // Obtener primer día del mes (0 = Domingo, 1 = Lunes, etc.)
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
        
        // Deshabilitar días pasados
        if (fechaDia < hoy) {
            diaElemento.classList.add('pasado');
        } else {
            // PRIORIDAD 1: Verificar si está bloqueado completamente (6 franjas)
            if (esFechaBloqueadaCompleta(fechaDia)) {
                diaElemento.classList.add('reservado');
                diaElemento.classList.add('fecha-especial-reservada');
                diaElemento.title = 'Día bloqueado - No disponible';
                // No se puede hacer clic
            } 
            // PRIORIDAD 2: Verificar si está en rango de poca disponibilidad (en NARANJA)
            else if (esFechaPocaDisponibilidad(fechaDia)) {
                diaElemento.classList.add('poca-disponibilidad');
                diaElemento.onclick = () => seleccionarFecha(fechaDia);
                diaElemento.style.cursor = 'pointer';
                diaElemento.title = 'Poca disponibilidad - Reserva pronto';
            }
            // PRIORIDAD 3: Verificar disponibilidad normal (reservas de la base de datos)
            else {
                const fechaStr = formatearFecha(fechaDia);
                const reservado = verificarDisponibilidad(fechaStr);
                
                if (reservado) {
                    diaElemento.classList.add('reservado');
                    diaElemento.title = 'Día reservado';
                } else {
                    diaElemento.classList.add('disponible');
                    diaElemento.onclick = () => seleccionarFecha(fechaDia);
                    diaElemento.style.cursor = 'pointer';
                }
            }
            
            // Marcar fines de semana
            const diaSemana = fechaDia.getDay();
            if (diaSemana === 0 || diaSemana === 6) {
                diaElemento.classList.add('fin-semana');
                diaElemento.style.backgroundColor = '#4CAF50'; // Verde
            }
        }
        
        grid.appendChild(diaElemento);
    }
}

// Función para seleccionar una fecha
function seleccionarFecha(fecha) {
    // Verificar si está bloqueado completamente antes de permitir selección
    if (esFechaBloqueadaCompleta(fecha)) {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion('❌ Esta fecha no está disponible', 'error');
        } else {
            alert('Esta fecha no está disponible');
        }
        return;
    }
    
    fechaSeleccionadaTemp = fecha;
    
    // Ocultar calendario y mostrar selector de hora
    document.getElementById('calendarioGrid').style.display = 'none';
    document.getElementById('selectorHora').style.display = 'block';
    
    // Ocultar también la sección de "sin fecha" cuando se selecciona una fecha
    const opcionSinFecha = document.querySelector('.opcion-sin-fecha');
    if (opcionSinFecha) {
        opcionSinFecha.style.display = 'none';
    }
    
    // Mostrar la fecha seleccionada
    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const fechaFormateada = fecha.toLocaleDateString('es-ES', opciones);
    document.getElementById('fechaSeleccionadaDisplay').textContent = fechaFormateada;
    
    // Verificar disponibilidad de horarios para ese día
    const fechaStr = formatearFecha(fecha);
    actualizarDisponibilidadHorarios(fechaStr);
}

// Función para actualizar la disponibilidad de horarios
function actualizarDisponibilidadHorarios(fechaStr) {
    const botonesHorario = document.querySelectorAll('.btn-horario');
    
    console.log(`⏰ Actualizando horarios para ${fechaStr}`);
    
    botonesHorario.forEach(btn => {
        // Resetear estado
        btn.classList.remove('horario-reservado');
        btn.disabled = false;
        
        // Obtener la hora del botón (formato: "08:00")
        const hora = btn.getAttribute('onclick').match(/'([^']+)'/)[1];
        
        // Verificar si este horario está reservado (permitir hasta 3 reservas por franja)
        const reservasEnHorario = reservasExistentes.filter(reserva => {
            const horaReserva = reserva.hora ? reserva.hora.substring(0, 5) : reserva.hora;
            return reserva.fecha === fechaStr && horaReserva === hora;
        }).length;
        
        // Verificar si este horario está bloqueado
        const bloqueado = bloqueosExistentes.some(bloqueo => {
            // Normalizar hora de bloqueo (quitar segundos si tiene)
            const horaBloqueo = bloqueo.franja_horaria ? bloqueo.franja_horaria.substring(0, 5) : null;
            return bloqueo.fecha === fechaStr && horaBloqueo === hora;
        });
        
        const MAX_RESERVAS_POR_FRANJA = 3;
        
        console.log(`   Hora ${hora}: reservas=${reservasEnHorario}/${MAX_RESERVAS_POR_FRANJA}, bloqueado=${bloqueado}`);
        
        if (bloqueado || reservasEnHorario >= MAX_RESERVAS_POR_FRANJA) {
            btn.classList.add('horario-reservado');
            btn.disabled = true;
            btn.title = bloqueado ? 'Horario bloqueado' : 'Horario completo (' + reservasEnHorario + '/' + MAX_RESERVAS_POR_FRANJA + ' reservas)';
        } else if (reservasEnHorario > 0) {
            // Mostrar indicador de que hay reservas pero aún hay espacio
            btn.title = reservasEnHorario + ' de ' + MAX_RESERVAS_POR_FRANJA + ' reservas ocupadas';
        }
    });
}

// Función para seleccionar una hora
function seleccionarHora(hora) {
    if (!fechaSeleccionadaTemp) return;
    
    const fechaStr = formatearFecha(fechaSeleccionadaTemp);
    
    // Verificar disponibilidad una vez más (reservas Y bloqueos)
    const reservasEnHorario = reservasExistentes.filter(reserva => {
        const horaReserva = reserva.hora ? reserva.hora.substring(0, 5) : reserva.hora;
        return reserva.fecha === fechaStr && horaReserva === hora;
    }).length;
    
    const bloqueado = bloqueosExistentes.some(bloqueo => {
        const horaBloqueo = bloqueo.franja_horaria ? bloqueo.franja_horaria.substring(0, 5) : null;
        return bloqueo.fecha === fechaStr && horaBloqueo === hora;
    });
    
    if (bloqueado || reservasEnHorario >= 3) {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion('⚠️ Este horario no está disponible', 'warning');
        } else {
            alert('Este horario no está disponible');
        }
        return;
    }
    
    // Marcar que se ha seleccionado una fecha válida
    window.fechaSeleccionadaValida = true;
    
    // Guardar fecha y hora en el formulario principal
    if (typeof window.actualizarFechaHoraDesdeCalendario === 'function') {
        window.actualizarFechaHoraDesdeCalendario(fechaStr, hora);
    }
    
    // Cerrar modal
    cerrarModalCalendario();
}

// Función para volver al calendario desde el selector de hora
function volverACalendario() {
    document.getElementById('calendarioGrid').style.display = 'grid';
    document.getElementById('selectorHora').style.display = 'none';
    
    // Mostrar de nuevo la opción de "sin fecha"
    const opcionSinFecha = document.querySelector('.opcion-sin-fecha');
    if (opcionSinFecha) {
        opcionSinFecha.style.display = 'block';
    }
    
    fechaSeleccionadaTemp = null;
}

// Función para formatear fecha en formato YYYY-MM-DD
function formatearFecha(fecha) {
    const año = fecha.getFullYear();
    const mes = String(fecha.getMonth() + 1).padStart(2, '0');
    const dia = String(fecha.getDate()).padStart(2, '0');
    return `${año}-${mes}-${dia}`;
}

// Función para verificar si un día está completamente reservado o bloqueado
function verificarDisponibilidad(fechaStr) {
    const horariosDisponibles = ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'];
    const MAX_RESERVAS_POR_FRANJA = 3;
    
    // Contar franjas completamente ocupadas (3+ reservas o bloqueadas)
    let franjasLlenas = 0;
    
    horariosDisponibles.forEach(hora => {
        // ¿Está bloqueada esta franja?
        const bloqueada = bloqueosExistentes.some(b => {
            const horaBloqueo = b.franja_horaria ? b.franja_horaria.substring(0, 5) : null;
            return b.fecha === fechaStr && horaBloqueo === hora;
        });
        
        if (bloqueada) {
            franjasLlenas++;
            return;
        }
        
        // ¿Tiene 3 o más reservas?
        const reservasEnFranja = reservasExistentes.filter(r => {
            const horaReserva = r.hora ? r.hora.substring(0, 5) : r.hora;
            return r.fecha === fechaStr && horaReserva === hora;
        }).length;
        
        if (reservasEnFranja >= MAX_RESERVAS_POR_FRANJA) {
            franjasLlenas++;
        }
    });
    
    console.log(`📊 Verificando disponibilidad ${fechaStr}: ${franjasLlenas}/${horariosDisponibles.length} franjas llenas`);
    
    // El día está completo solo si TODAS las franjas están llenas
    return franjasLlenas >= horariosDisponibles.length;
}

// Cerrar modal al hacer clic fuera del contenido
document.addEventListener('click', function(e) {
    const modal = document.getElementById('modalCalendario');
    if (modal && e.target === modal) {
        cerrarModalCalendario();
    }
});

// Cerrar modal con la tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modalCalendario');
        if (modal && modal.style.display === 'flex') {
            cerrarModalCalendario();
        }
    }
});