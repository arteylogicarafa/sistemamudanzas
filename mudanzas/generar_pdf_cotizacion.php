<?php
// generar_pdf_cotizacion.php
require_once 'db.php';
require_once('fpdf/fpdf.php');
session_start();

if (!isset($_GET['id'])) {
    die('ID de cotización no proporcionado');
}

$cotizacion_id = intval($_GET['id']);
$conn = getConnection();

// Obtener datos de la cotización con toda la información
$sql = "SELECT 
            c.*,
            cl.nombre,
            cl.apellidos,
            cl.email,
            cl.telefono,
            cl.telefono_alternativo,
            cl.notas as notas_cliente,
            tp1.nombre as tipo_origen,
            tp2.nombre as tipo_destino
        FROM cotizaciones c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN tipos_propiedad tp1 ON c.recogida_tipo_propiedad_id = tp1.id
        LEFT JOIN tipos_propiedad tp2 ON c.entrega_tipo_propiedad_id = tp2.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Cotización no encontrada");
}

$cotizacion = $result->fetch_assoc();
$stmt->close();

// Obtener items de la cotización agrupados por categoría
$sql_items = "SELECT 
                ci.cantidad,
                ci.subtotal,
                im.nombre as item_nombre,
                im.metros_cubicos,
                cat.nombre as categoria_nombre,
                cat.orden as categoria_orden
              FROM cotizacion_items ci
              INNER JOIN items_mudanza im ON ci.item_id = im.id
              INNER JOIN categorias_items cat ON im.categoria_id = cat.id
              WHERE ci.cotizacion_id = ?
              ORDER BY cat.orden, im.orden";

$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $cotizacion_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

$items_por_categoria = array();
while ($row = $result_items->fetch_assoc()) {
    $categoria = $row['categoria_nombre'];
    if (!isset($items_por_categoria[$categoria])) {
        $items_por_categoria[$categoria] = array();
    }
    $items_por_categoria[$categoria][] = $row;
}

$stmt_items->close();
$conn->close();

// Función helper para convertir texto UTF-8 a ISO-8859-1 (soluciona acentos y ñ)
function convertirTexto($texto) {
    if (empty($texto)) return $texto;
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $texto);
}

// Crear PDF mejorado con esquema negro y detalles rojos
class PDF extends FPDF
{
    private $rojo = array(200, 0, 0); // Rojo para detalles pequeños
    private $negro = array(40, 40, 40); // Negro principal
    private $gris = array(100, 100, 100); // Gris para texto secundario
    
    function Header()
    {
        // Fondo del encabezado en negro
        $this->SetFillColor($this->negro[0], $this->negro[1], $this->negro[2]);
        $this->Rect(0, 0, 210, 40, 'F');
        
        // Logo o título de empresa en blanco
        $this->SetFont('Arial','B',22);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(12);
        $this->Cell(0,10,convertirTexto('PORTES Y MUDANZAS SAURA'),0,1,'C');
        
        // Subtítulo con detalle rojo
        $this->SetFont('Arial','',11);
        $this->SetTextColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Cell(0,6,convertirTexto('Servicio Profesional de Mudanzas'),0,1,'C');
        
        $this->Ln(15);
    }
    
    function Footer()
    {
        $this->SetY(-25);
        
        // Línea decorativa roja
        $this->SetDrawColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        
        $this->Ln(3);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor($this->gris[0], $this->gris[1], $this->gris[2]);
        
        // Información de contacto en pie de página
        $this->Cell(0,4,convertirTexto('Tel: +34 123 456 789 | Email: info@mudanzassaura.com | www.mudanzassaura.com'),0,1,'C');
        $this->Cell(0,4,convertirTexto('Página ').$this->PageNo().' de {nb}',0,0,'C');
    }
    
    function SectionTitle($title, $icon = '')
    {
        $this->SetFont('Arial','B',11);
        $this->SetFillColor(245, 245, 245);
        $this->SetTextColor($this->negro[0], $this->negro[1], $this->negro[2]);
        $this->Cell(0,7,' '.$icon.' '.convertirTexto($title),0,1,'L',true);
        
        // Línea roja debajo del título
        $this->SetDrawColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->SetLineWidth(0.3);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(3);
    }
    
    function InfoRow($label, $value, $fullWidth = false)
    {
        $this->SetFont('Arial','',10);
        $this->SetTextColor($this->gris[0], $this->gris[1], $this->gris[2]);
        
        if ($fullWidth) {
            $this->Cell(0,6,convertirTexto($label),0,1);
            $this->SetFont('Arial','B',10);
            $this->SetTextColor($this->negro[0], $this->negro[1], $this->negro[2]);
            $this->Cell(0,6,'    '.convertirTexto($value),0,1);
        } else {
            $this->Cell(55,6,convertirTexto($label),0,0);
            $this->SetFont('Arial','B',10);
            $this->SetTextColor($this->negro[0], $this->negro[1], $this->negro[2]);
            $this->Cell(0,6,convertirTexto($value),0,1);
        }
    }
    
    function InfoBox($title, $content, $x, $y, $w, $h)
    {
        $this->SetXY($x, $y);
        $this->SetFillColor(250, 250, 250);
        
        // Borde rojo sutil
        $this->SetDrawColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->SetLineWidth(0.5);
        $this->Rect($x, $y, $w, $h, 'D');
        
        $this->SetFont('Arial','',9);
        $this->SetTextColor($this->gris[0], $this->gris[1], $this->gris[2]);
        $this->Cell($w, 5, convertirTexto($title), 0, 1, 'C');
        
        $this->SetX($x);
        $this->SetFont('Arial','B',13);
        $this->SetTextColor($this->negro[0], $this->negro[1], $this->negro[2]);
        $this->Cell($w, 8, convertirTexto($content), 0, 1, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 30);

// TÍTULO PRINCIPAL (sin borde)
$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(40, 40, 40);
$pdf->Cell(0,10,convertirTexto('COTIZACIÓN DE MUDANZA'),0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0,6,convertirTexto('Paquete Premium - Servicio Completo'),0,1,'C');
$pdf->Ln(5);

// INFORMACIÓN DE REFERENCIA Y FECHA (sin cajas)
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(100, 100, 100);
$info_text = 'Ref: ' . $cotizacion['referencia'] . '  |  ' . 
             convertirTexto('Fecha emisión: ') . date('d/m/Y') . '  |  ' . 
             'Estado: ' . convertirTexto(ucfirst($cotizacion['estado']));
$pdf->Cell(0, 6, $info_text, 0, 1, 'C');
$pdf->Ln(3);

// INFORMACIÓN DEL CLIENTE
$pdf->SectionTitle('DATOS DEL CLIENTE');
$pdf->InfoRow('Cliente:', $cotizacion['nombre'].' '.$cotizacion['apellidos']);
$pdf->InfoRow(convertirTexto('Teléfono:'), $cotizacion['telefono']);
$pdf->InfoRow('Email:', $cotizacion['email']);
if ($cotizacion['telefono_alternativo']) {
    $pdf->InfoRow(convertirTexto('Teléfono Alternativo:'), $cotizacion['telefono_alternativo']);
}
$pdf->Ln(3);

// FECHA Y HORA DE MUDANZA
$pdf->SectionTitle(convertirTexto('PROGRAMACIÓN DE LA MUDANZA'));
if ($cotizacion['sin_fecha']) {
    $pdf->InfoRow('Fecha:', 'Sin fecha definida - A coordinar');
} else {
    $fecha_formato = date('d/m/Y', strtotime($cotizacion['fecha_mudanza']));
    $pdf->InfoRow('Fecha programada:', $fecha_formato);
    if ($cotizacion['hora_mudanza']) {
        $hora_formato = date('H:i', strtotime($cotizacion['hora_mudanza']));
        $pdf->InfoRow('Hora programada:', $hora_formato);
    }
}
if ($cotizacion['tiempo_estimado_horas'] > 0) {
    $pdf->InfoRow('Tiempo estimado:', number_format($cotizacion['tiempo_estimado_horas'], 2).' horas');
}
$pdf->Ln(3);

// DIRECCIÓN DE RECOGIDA CON DETALLES
$pdf->SectionTitle(convertirTexto('DIRECCIÓN DE RECOGIDA'));
$pdf->InfoRow(convertirTexto('Dirección:'), $cotizacion['recogida_direccion'], true);
$pdf->InfoRow('Localidad:', $cotizacion['recogida_localidad']);
$pdf->InfoRow('Provincia:', $cotizacion['recogida_provincia']);
$pdf->InfoRow(convertirTexto('Código Postal:'), $cotizacion['recogida_codigo_postal']);
$pdf->InfoRow('Tipo de Propiedad:', $cotizacion['tipo_origen']);
if ($cotizacion['recogida_piso'] > 0) {
    $ascensor = $cotizacion['recogida_tiene_ascensor'] ? convertirTexto('Sí') : 'No';
    $pdf->InfoRow('Piso:', convertirTexto($cotizacion['recogida_piso'].'º - Ascensor: '.$ascensor));
}
$pdf->Ln(3);

// DIRECCIÓN DE ENTREGA CON DETALLES
$pdf->SectionTitle(convertirTexto('DIRECCIÓN DE ENTREGA'));
$pdf->InfoRow(convertirTexto('Dirección:'), $cotizacion['entrega_direccion'], true);
$pdf->InfoRow('Localidad:', $cotizacion['entrega_localidad']);
$pdf->InfoRow('Provincia:', $cotizacion['entrega_provincia']);
$pdf->InfoRow(convertirTexto('Código Postal:'), $cotizacion['entrega_codigo_postal']);
$pdf->InfoRow('Tipo de Propiedad:', $cotizacion['tipo_destino']);
if ($cotizacion['entrega_piso'] > 0) {
    $ascensor = $cotizacion['entrega_tiene_ascensor'] ? convertirTexto('Sí') : 'No';
    $pdf->InfoRow('Piso:', convertirTexto($cotizacion['entrega_piso'].'º - Ascensor: '.$ascensor));
}
$pdf->Ln(3);

// INFORMACIÓN DE DISTANCIA Y VOLUMEN
$pdf->SectionTitle('DETALLES DEL SERVICIO');
if ($cotizacion['distancia_km'] > 0) {
    $pdf->InfoRow('Distancia estimada:', number_format($cotizacion['distancia_km'], 2).' km');
}
if ($cotizacion['total_metros_cubicos'] > 0) {
    $pdf->InfoRow('Volumen total:', number_format($cotizacion['total_metros_cubicos'], 2).' m³');
}
if ($cotizacion['ayudante_extra']) {
    $pdf->InfoRow('Ayudante extra:', convertirTexto('Sí - Incluido'));
}
$pdf->Ln(3);

// INVENTARIO POR CATEGORÍAS
$pdf->SectionTitle(convertirTexto('INVENTARIO DE ARTÍCULOS'));
$pdf->Ln(2);

foreach ($items_por_categoria as $categoria => $items) {
    $pdf->SetFont('Arial','B',10);
    $pdf->SetTextColor(200, 0, 0); // Rojo para categorías
    $pdf->Cell(0,6,convertirTexto($categoria),0,1);
    
    $pdf->SetFont('Arial','',9);
    $pdf->SetTextColor(40, 40, 40);
    
    foreach ($items as $item) {
        $pdf->Cell(10,5,'',0,0);
        $item_text = $item['cantidad'].'x '.$item['item_nombre'];
        if ($item['metros_cubicos'] > 0) {
            $item_text .= ' ('.(number_format($item['metros_cubicos'] * $item['cantidad'], 2)).' m³)';
        }
        $pdf->Cell(0,5,convertirTexto($item_text),0,1);
    }
    $pdf->Ln(2);
}

// DESGLOSE DE COSTOS
$pdf->AddPage();
$pdf->SectionTitle('DESGLOSE DE COSTOS');
$pdf->Ln(2);

// Tabla de costos
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('Arial','B',10);
$pdf->SetTextColor(40, 40, 40);
$pdf->Cell(130,8,'CONCEPTO',1,0,'L',true);
$pdf->Cell(50,8,'IMPORTE',1,1,'R',true);

$pdf->SetFont('Arial','',10);
$conceptos = array(
    'Costo por distancia ('.number_format($cotizacion['distancia_km'], 2).' km)' => $cotizacion['costo_distancia'],
    'Costo de servicios adicionales' => $cotizacion['costo_servicios'],
    'Costo de transporte extra' => $cotizacion['costo_transporte_extra'],
    'Costo de embalaje' => $cotizacion['costo_embalaje'],
    'Costo de montaje' => $cotizacion['costo_montaje'],
    'Costo de desmontaje' => $cotizacion['costo_desmontaje'],
    'Costo de ayudante extra' => $cotizacion['costo_ayudante']
);

foreach ($conceptos as $concepto => $valor) {
    if ($valor > 0) {
        $pdf->Cell(130,7,convertirTexto($concepto),1,0,'L');
        $pdf->Cell(50,7,convertirTexto('€ ').number_format($valor, 2),1,1,'R');
    }
}

// SUBTOTAL
if ($cotizacion['subtotal'] > 0) {
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(130,8,'SUBTOTAL',1,0,'L',true);
    $pdf->Cell(50,8,'EUR '.number_format($cotizacion['subtotal'], 2),1,1,'R',true);
}

// TOTAL FINAL - Con detalle rojo
$pdf->Ln(2);
$pdf->SetFont('Arial','B',15);
$pdf->SetFillColor(40, 40, 40); // Fondo negro
$pdf->SetTextColor(255, 255, 255); // Texto blanco
$pdf->SetDrawColor(200, 0, 0); // Borde rojo
$pdf->SetLineWidth(0.8);
$pdf->Cell(130,12,'TOTAL ESTIMADO',1,0,'L',true);
$pdf->Cell(50,12,'EUR '.number_format($cotizacion['total_final'], 2),1,1,'R',true);

// MÉTODO DE PAGO
if ($cotizacion['metodo_pago']) {
    $pdf->Ln(3);
    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(40, 40, 40);
    $pdf->Cell(0,6,convertirTexto('INFORMACIÓN DE PAGO'),0,1);
    
    // Línea roja debajo
    $pdf->SetDrawColor(200, 0, 0);
    $pdf->SetLineWidth(0.3);
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
    $pdf->Ln(3);
    
    $pdf->SetFont('Arial','',10);
    $pdf->SetTextColor(40, 40, 40);
    
    $metodos = array(
        'paypal' => 'PayPal',
        'destino' => 'Pago en destino',
        'redsys' => convertirTexto('Tarjeta de crédito/débito (RedSys)')
    );
    $pdf->InfoRow(convertirTexto('Método de pago:'), $metodos[$cotizacion['metodo_pago']] ?? 'No especificado');
    
    $estados = array(
        'pendiente' => 'Pendiente',
        'pagado' => 'Pagado',
        'fallido' => 'Fallido',
        'pago_rechazado' => 'Rechazado'
    );
    $pdf->InfoRow('Estado del pago:', $estados[$cotizacion['estado_pago']] ?? 'No especificado');
    
    if ($cotizacion['fecha_pago']) {
        $fecha_pago = date('d/m/Y H:i', strtotime($cotizacion['fecha_pago']));
        $pdf->InfoRow('Fecha de pago:', $fecha_pago);
    }
    
    if ($cotizacion['codigo_autorizacion_pago']) {
        $pdf->InfoRow(convertirTexto('Código de autorización:'), $cotizacion['codigo_autorizacion_pago']);
    }
    
    if ($cotizacion['tarjeta_ultimos_digitos']) {
        $pdf->InfoRow('Tarjeta terminada en:', '****'.$cotizacion['tarjeta_ultimos_digitos']);
    }
}

// NOTAS ADICIONALES
if ($cotizacion['notas_cliente']) {
    $pdf->Ln(5);
    $pdf->SectionTitle('NOTAS ADICIONALES');
    $pdf->SetFont('Arial','',10);
    $pdf->SetTextColor(40, 40, 40);
    $pdf->MultiCell(0,5,convertirTexto($cotizacion['notas_cliente']));
}

// TÉRMINOS Y CONDICIONES
$pdf->Ln(8);
$pdf->SetFont('Arial','B',11);
$pdf->SetTextColor(40, 40, 40);
$pdf->Cell(0,6,convertirTexto('TÉRMINOS Y CONDICIONES'),0,1);

// Línea roja debajo
$pdf->SetDrawColor(200, 0, 0);
$pdf->SetLineWidth(0.3);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(3);

$pdf->SetFont('Arial','',8);
$pdf->SetTextColor(60);
$terminos = array(
    convertirTexto('- Esta cotización tiene una validez de 30 días desde la fecha de emisión.'),
    convertirTexto('- Los precios incluyen IVA y pueden estar sujetos a cambios según las condiciones finales del servicio.'),
    convertirTexto('- El tiempo estimado puede variar dependiendo de las condiciones de acceso y volumen real de enseres.'),
    convertirTexto('- Se requiere confirmación con 48 horas de antelación para garantizar la disponibilidad.'),
    convertirTexto('- Los objetos de valor deben ser declarados previamente y pueden requerir un seguro adicional.'),
    convertirTexto('- El cliente debe proporcionar acceso adecuado en origen y destino (permisos de parking, ascensor, etc.).')
);

foreach ($terminos as $termino) {
    $pdf->MultiCell(0,4,$termino);
}

// Texto legal al final
$pdf->Ln(3);
$pdf->SetFont('Arial','I',7);
$pdf->SetTextColor(100);
$pdf->MultiCell(0,3,convertirTexto('Este documento constituye una cotización preliminar y no un contrato vinculante. Todos los servicios de transporte están sujetos a los términos y condiciones comerciales de Portes y Mudanzas Saura. Para formalizar el servicio se requiere la firma de un contrato específico.'));

// Salida del PDF
$filename = 'Cotizacion_'.$cotizacion['referencia'].'.pdf';
$pdf->Output('D', $filename);
?>