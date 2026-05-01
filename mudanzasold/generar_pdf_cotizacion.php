<?php
// generar_pdf_cotizacion_mejorado.php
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

// Crear PDF mejorado
class PDF extends FPDF
{
    private $rojo = array(233, 40, 40); // #e92828
    
    function Header()
    {
        // Fondo del encabezado
        $this->SetFillColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Rect(0, 0, 210, 40, 'F');
        
        // Logo o título de empresa
        $this->SetFont('Arial','B',22);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(12);
        $this->Cell(0,10,'PORTES Y MUDANZAS SAURA',0,1,'C');
        
        // Subtítulo
        $this->SetFont('Arial','',11);
        $this->Cell(0,6,'Servicio Profesional de Mudanzas',0,1,'C');
        
        $this->Ln(10);
    }
    
    function Footer()
    {
        $this->SetY(-25);
        
        // Línea decorativa
        $this->SetDrawColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        
        $this->Ln(3);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(100);
        
        // Información de contacto en pie de página
        $this->Cell(0,4,'Tel: +34 123 456 789 | Email: info@mudanzassaura.com | www.mudanzassaura.com',0,1,'C');
        $this->Cell(0,4,'Página '.$this->PageNo().' de {nb}',0,0,'C');
    }
    
    function SectionTitle($title, $icon = '')
    {
        $this->SetFont('Arial','B',12);
        $this->SetFillColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0,8,' '.$icon.' '.$title,0,1,'L',true);
        $this->Ln(2);
    }
    
    function InfoRow($label, $value, $fullWidth = false)
    {
        $this->SetFont('Arial','',10);
        $this->SetTextColor(80);
        
        if ($fullWidth) {
            $this->Cell(0,6,$label,0,1);
            $this->SetFont('Arial','B',10);
            $this->SetTextColor(0);
            $this->Cell(0,6,'    '.$value,0,1);
        } else {
            $this->Cell(55,6,$label,0,0);
            $this->SetFont('Arial','B',10);
            $this->SetTextColor(0);
            $this->Cell(0,6,$value,0,1);
        }
    }
    
    function InfoBox($title, $content, $x, $y, $w, $h)
    {
        $this->SetXY($x, $y);
        $this->SetFillColor(245, 245, 245);
        $this->Rect($x, $y, $w, $h, 'F');
        
        $this->SetFont('Arial','B',9);
        $this->SetTextColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Cell($w, 5, $title, 0, 1, 'C');
        
        $this->SetX($x);
        $this->SetFont('Arial','B',14);
        $this->SetTextColor(0);
        $this->Cell($w, 8, $content, 0, 1, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 30);

// TÍTULO PRINCIPAL CON CAJA
$pdf->SetFillColor(245, 245, 245);
$pdf->Rect(10, $pdf->GetY(), 190, 20, 'F');
$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(233, 40, 40);
$pdf->Cell(0,10,'COTIZACIÓN DE MUDANZA',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0);
$pdf->Cell(0,6,'Paquete Premium - Servicio Completo',0,1,'C');
$pdf->Ln(5);

// INFORMACIÓN DE REFERENCIA Y FECHA
$currentY = $pdf->GetY();
$pdf->InfoBox('REFERENCIA', $cotizacion['referencia'], 15, $currentY, 60, 15);
$pdf->InfoBox('FECHA EMISIÓN', date('d/m/Y'), 75, $currentY, 60, 15);
$pdf->InfoBox('ESTADO', strtoupper($cotizacion['estado']), 135, $currentY, 60, 15);
$pdf->SetY($currentY + 20);

// INFORMACIÓN DEL CLIENTE
$pdf->SectionTitle('DATOS DEL CLIENTE');
$pdf->InfoRow('Cliente:', $cotizacion['nombre'].' '.$cotizacion['apellidos']);
$pdf->InfoRow('Teléfono:', $cotizacion['telefono']);
$pdf->InfoRow('Email:', $cotizacion['email']);
if ($cotizacion['telefono_alternativo']) {
    $pdf->InfoRow('Teléfono Alternativo:', $cotizacion['telefono_alternativo']);
}
$pdf->Ln(3);

// FECHA Y HORA DE MUDANZA
$pdf->SectionTitle('PROGRAMACIÓN DE LA MUDANZA');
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
$pdf->SectionTitle('DIRECCIÓN DE RECOGIDA');
$pdf->InfoRow('Dirección:', $cotizacion['recogida_direccion'], true);
$pdf->InfoRow('Localidad:', $cotizacion['recogida_localidad']);
$pdf->InfoRow('Provincia:', $cotizacion['recogida_provincia']);
$pdf->InfoRow('Código Postal:', $cotizacion['recogida_codigo_postal']);
$pdf->InfoRow('Tipo de Propiedad:', $cotizacion['tipo_origen']);
if ($cotizacion['recogida_piso'] > 0) {
    $ascensor = $cotizacion['recogida_tiene_ascensor'] ? 'Sí' : 'No';
    $pdf->InfoRow('Piso:', $cotizacion['recogida_piso'].'º - Ascensor: '.$ascensor);
}
$pdf->Ln(3);

// DIRECCIÓN DE ENTREGA CON DETALLES
$pdf->SectionTitle('DIRECCIÓN DE ENTREGA');
$pdf->InfoRow('Dirección:', $cotizacion['entrega_direccion'], true);
$pdf->InfoRow('Localidad:', $cotizacion['entrega_localidad']);
$pdf->InfoRow('Provincia:', $cotizacion['entrega_provincia']);
$pdf->InfoRow('Código Postal:', $cotizacion['entrega_codigo_postal']);
$pdf->InfoRow('Tipo de Propiedad:', $cotizacion['tipo_destino']);
if ($cotizacion['entrega_piso'] > 0) {
    $ascensor = $cotizacion['entrega_tiene_ascensor'] ? 'Sí' : 'No';
    $pdf->InfoRow('Piso:', $cotizacion['entrega_piso'].'º - Ascensor: '.$ascensor);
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
    $pdf->InfoRow('Ayudante extra:', 'Sí - Incluido');
}
$pdf->Ln(3);

// INVENTARIO POR CATEGORÍAS
$pdf->SectionTitle('INVENTARIO DE ARTÍCULOS');
$pdf->Ln(2);

foreach ($items_por_categoria as $categoria => $items) {
    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(233, 40, 40);
    $pdf->Cell(0,6,$categoria,0,1);
    
    $pdf->SetFont('Arial','',10);
    $pdf->SetTextColor(0);
    
    foreach ($items as $item) {
        $pdf->Cell(10,5,'',0,0);
        $item_text = $item['cantidad'].'x '.$item['item_nombre'];
        if ($item['metros_cubicos'] > 0) {
            $item_text .= ' ('.(number_format($item['metros_cubicos'] * $item['cantidad'], 2)).' m³)';
        }
        $pdf->Cell(0,5,$item_text,0,1);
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
        $pdf->Cell(130,7,$concepto,1,0,'L');
        $pdf->Cell(50,7,'€ '.number_format($valor, 2),1,1,'R');
    }
}

// SUBTOTAL
if ($cotizacion['subtotal'] > 0) {
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(130,8,'SUBTOTAL',1,0,'L',true);
    $pdf->Cell(50,8,'EUR '.number_format($cotizacion['subtotal'], 2),1,1,'R',true);
}

// TOTAL FINAL
$pdf->Ln(2);
$pdf->SetFont('Arial','B',16);
$pdf->SetFillColor(233, 40, 40);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(130,12,'TOTAL ESTIMADO',1,0,'L',true);
$pdf->Cell(50,12,'EUR '.number_format($cotizacion['total_final'], 2),1,1,'R',true);

// MÉTODO DE PAGO
if ($cotizacion['metodo_pago']) {
    $pdf->Ln(3);
    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(233, 40, 40);
    $pdf->Cell(0,6,'INFORMACIÓN DE PAGO',0,1);
    
    $pdf->SetFont('Arial','',10);
    $pdf->SetTextColor(0);
    
    $metodos = array(
        'paypal' => 'PayPal',
        'destino' => 'Pago en destino',
        'redsys' => 'Tarjeta de crédito/débito (RedSys)'
    );
    $pdf->InfoRow('Método de pago:', $metodos[$cotizacion['metodo_pago']] ?? 'No especificado');
    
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
        $pdf->InfoRow('Código de autorización:', $cotizacion['codigo_autorizacion_pago']);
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
    $pdf->SetTextColor(0);
    $pdf->MultiCell(0,5,$cotizacion['notas_cliente']);
}

// TÉRMINOS Y CONDICIONES
$pdf->Ln(8);
$pdf->SetFont('Arial','B',11);
$pdf->SetTextColor(233, 40, 40);
$pdf->Cell(0,6,'TÉRMINOS Y CONDICIONES',0,1);

$pdf->SetFont('Arial','',8);
$pdf->SetTextColor(60);
$terminos = array(
    '- Esta cotización tiene una validez de 30 días desde la fecha de emisión.',
    '- Los precios incluyen IVA y pueden estar sujetos a cambios según las condiciones finales del servicio.',
    '- El tiempo estimado puede variar dependiendo de las condiciones de acceso y volumen real de enseres.',
    '- Se requiere confirmación con 48 horas de antelación para garantizar la disponibilidad.',
    '- Los objetos de valor deben ser declarados previamente y pueden requerir un seguro adicional.',
    '- El cliente debe proporcionar acceso adecuado en origen y destino (permisos de parking, ascensor, etc.).'
);

foreach ($terminos as $termino) {
    $pdf->MultiCell(0,4,$termino);
}

// Texto legal al final
$pdf->Ln(3);
$pdf->SetFont('Arial','I',7);
$pdf->SetTextColor(100);
$pdf->MultiCell(0,3,'Este documento constituye una cotización preliminar y no un contrato vinculante. Todos los servicios de transporte están sujetos a los términos y condiciones comerciales de Portes y Mudanzas Saura. Para formalizar el servicio se requiere la firma de un contrato específico.');

// Salida del PDF
$filename = 'Cotizacion_'.$cotizacion['referencia'].'.pdf';
$pdf->Output('D', $filename);
?>