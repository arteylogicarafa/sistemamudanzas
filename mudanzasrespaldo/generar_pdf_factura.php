<?php
// generar_pdf_factura.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';
require_once('fpdf/fpdf.php');
session_start();

if (!isset($_GET['id'])) {
    die('ID de cotización no proporcionado');
}

$cotizacion_id = intval($_GET['id']);
$conn = getConnection();

// Obtener datos de la cotización (sin campos que pueden no existir)
$sql = "SELECT 
            c.*,
            cl.nombre,
            cl.apellidos,
            cl.email,
            cl.telefono,
            tp1.nombre as tipo_origen,
            tp2.nombre as tipo_destino
        FROM cotizaciones c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN tipos_propiedad tp1 ON c.recogida_tipo_propiedad_id = tp1.id
        LEFT JOIN tipos_propiedad tp2 ON c.entrega_tipo_propiedad_id = tp2.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Cotización no encontrada");
}

$cotizacion = $result->fetch_assoc();
$stmt->close();

// Verificar que la cotización esté confirmada o completada
if ($cotizacion['estado'] !== 'confirmada' && $cotizacion['estado'] !== 'completada') {
    die("Solo se pueden generar facturas para cotizaciones confirmadas o completadas. Estado actual: " . $cotizacion['estado']);
}

// Obtener items de la cotización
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
if (!$stmt_items) {
    die("Error en la consulta de items: " . $conn->error);
}

$stmt_items->bind_param("i", $cotizacion_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

$items = array();
while ($row = $result_items->fetch_assoc()) {
    $items[] = $row;
}

$stmt_items->close();
$conn->close();

// Generar número de factura basado en la referencia
$numero_factura = 'F-'.date('Y').'-'.str_pad($cotizacion_id, 6, '0', STR_PAD_LEFT);
$fecha_factura = $cotizacion['fecha_pago'] ? date('d/m/Y', strtotime($cotizacion['fecha_pago'])) : date('d/m/Y');

// Calcular IVA (21%)
$total_con_iva = floatval($cotizacion['total_final']);
$base_imponible = $total_con_iva / 1.21;
$iva = $total_con_iva - $base_imponible;

// Crear PDF de Factura
class FacturaPDF extends FPDF
{
    private $rojo = array(233, 40, 40); // #e92828
    private $numero_factura;
    private $fecha_factura;
    
    function __construct($numero_factura, $fecha_factura)
    {
        parent::__construct();
        $this->numero_factura = $numero_factura;
        $this->fecha_factura = $fecha_factura;
    }
    
    function Header()
    {
        // Fondo del encabezado
        $this->SetFillColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Rect(0, 0, 210, 45, 'F');
        
        // Información de la empresa (izquierda)
        $this->SetFont('Arial','B',18);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(15, 12);
        $this->Cell(100,7,'PORTES Y MUDANZAS SAURA',0,1);
        
        $this->SetFont('Arial','',9);
        $this->SetX(15);
        $this->Cell(100,4,'CIF: B-12345678',0,1);
        $this->SetX(15);
        $this->Cell(100,4,'C/ Ejemplo, 123 - 28001 Madrid',0,1);
        $this->SetX(15);
        $this->Cell(100,4,'Tel: +34 123 456 789',0,1);
        $this->SetX(15);
        $this->Cell(100,4,'info@mudanzassaura.com',0,1);
        
        // FACTURA (derecha)
        $this->SetXY(125, 12);
        $this->SetFont('Arial','B',24);
        $this->Cell(70,10,'FACTURA',0,1,'R');
        
        $this->SetXY(125, 24);
        $this->SetFont('Arial','B',11);
        $this->Cell(70,5,$this->numero_factura,0,1,'R');
        
        $this->SetXY(125, 30);
        $this->SetFont('Arial','',10);
        $this->Cell(70,5,'Fecha: '.$this->fecha_factura,0,1,'R');
        
        $this->Ln(15);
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
        
        // Información bancaria y contacto
        $this->Cell(0,4,'Banco: ES12 1234 5678 90 1234567890 | Tel: +34 123 456 789 | www.mudanzassaura.com',0,1,'C');
        $this->Cell(0,4,'Pagina '.$this->PageNo(),0,0,'C');
    }
    
    function ClientBox($cliente)
    {
        $this->SetFillColor(245, 245, 245);
        $this->Rect(15, $this->GetY(), 90, 35, 'F');
        
        $this->SetFont('Arial','B',10);
        $this->SetTextColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Cell(0,6,'FACTURADO A:',0,1);
        
        $this->SetFont('Arial','B',11);
        $this->SetTextColor(0);
        $nombre_completo = trim($cliente['nombre'] . ' ' . $cliente['apellidos']);
        $this->Cell(0,5,$nombre_completo,0,1);
        
        $this->SetFont('Arial','',9);
        $this->Cell(0,4,'Tel: '.$cliente['telefono'],0,1);
        $this->Cell(0,4,'Email: '.$cliente['email'],0,1);
    }
    
    function ServiceBox($cotizacion)
    {
        $currentY = $this->GetY();
        
        $this->SetFillColor(245, 245, 245);
        $this->Rect(110, $currentY, 85, 35, 'F');
        
        $this->SetXY(110, $currentY);
        $this->SetFont('Arial','B',10);
        $this->SetTextColor($this->rojo[0], $this->rojo[1], $this->rojo[2]);
        $this->Cell(0,6,'DETALLES DEL SERVICIO:',0,1);
        
        $this->SetX(110);
        $this->SetFont('Arial','',9);
        $this->SetTextColor(0);
        
        $fecha_mudanza = $cotizacion['sin_fecha'] ? 'A coordinar' : date('d/m/Y', strtotime($cotizacion['fecha_mudanza']));
        $this->Cell(0,4,'Fecha mudanza: '.$fecha_mudanza,0,1);
        
        $this->SetX(110);
        $this->Cell(0,4,'Ref. Cotizacion: '.$cotizacion['referencia'],0,1);
        
        $this->SetX(110);
        $this->Cell(0,4,'Origen: '.$cotizacion['recogida_localidad'],0,1);
        
        $this->SetX(110);
        $this->Cell(0,4,'Destino: '.$cotizacion['entrega_localidad'],0,1);
        
        if ($cotizacion['distancia_km'] > 0) {
            $this->SetX(110);
            $this->Cell(0,4,'Distancia: '.number_format($cotizacion['distancia_km'], 2).' km',0,1);
        }
        
        if ($cotizacion['total_metros_cubicos'] > 0) {
            $this->SetX(110);
            $this->Cell(0,4,'Volumen: '.number_format($cotizacion['total_metros_cubicos'], 2).' m3',0,1);
        }
    }
}

try {
    $pdf = new FacturaPDF($numero_factura, $fecha_factura);
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true, 30);

    // Cajas de información
    $pdf->ClientBox($cotizacion);
    $pdf->ServiceBox($cotizacion);

    $pdf->Ln(38);

    // Tabla de conceptos/servicios
    $pdf->SetFont('Arial','B',10);
    $pdf->SetFillColor(233, 40, 40);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(15,8,'Cant.',1,0,'C',true);
    $pdf->Cell(105,8,'Descripcion',1,0,'L',true);
    $pdf->Cell(30,8,'Precio Unit.',1,0,'R',true);
    $pdf->Cell(30,8,'Total',1,1,'R',true);

    $pdf->SetFont('Arial','',9);
    $pdf->SetTextColor(0);

    // Servicios principales agrupados
    $servicios_factura = array();
    
    // Servicio de mudanza (items agrupados por categoría)
    $categorias_agrupadas = array();
    foreach ($items as $item) {
        $cat = $item['categoria_nombre'];
        if (!isset($categorias_agrupadas[$cat])) {
            $categorias_agrupadas[$cat] = array(
                'cantidad' => 0,
                'total' => 0
            );
        }
        $categorias_agrupadas[$cat]['cantidad'] += $item['cantidad'];
        $categorias_agrupadas[$cat]['total'] += $item['subtotal'];
    }
    
    foreach ($categorias_agrupadas as $cat_nombre => $cat_datos) {
        if ($cat_datos['total'] > 0) {
            $servicios_factura[] = array(
                'cantidad' => 1,
                'descripcion' => $cat_nombre . ' (' . $cat_datos['cantidad'] . ' articulos)',
                'precio_unitario' => $cat_datos['total'],
                'total' => $cat_datos['total']
            );
        }
    }
    
    // Servicios adicionales
    if ($cotizacion['costo_distancia'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Transporte ('.number_format($cotizacion['distancia_km'], 2).' km)',
            'precio_unitario' => $cotizacion['costo_distancia'],
            'total' => $cotizacion['costo_distancia']
        );
    }

    if ($cotizacion['costo_servicios'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Servicios adicionales',
            'precio_unitario' => $cotizacion['costo_servicios'],
            'total' => $cotizacion['costo_servicios']
        );
    }

    if ($cotizacion['costo_transporte_extra'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Transporte extra (exceso de volumen)',
            'precio_unitario' => $cotizacion['costo_transporte_extra'],
            'total' => $cotizacion['costo_transporte_extra']
        );
    }

    if ($cotizacion['costo_embalaje'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Servicio de embalaje',
            'precio_unitario' => $cotizacion['costo_embalaje'],
            'total' => $cotizacion['costo_embalaje']
        );
    }

    if ($cotizacion['costo_montaje'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Servicio de montaje',
            'precio_unitario' => $cotizacion['costo_montaje'],
            'total' => $cotizacion['costo_montaje']
        );
    }

    if ($cotizacion['costo_desmontaje'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Servicio de desmontaje',
            'precio_unitario' => $cotizacion['costo_desmontaje'],
            'total' => $cotizacion['costo_desmontaje']
        );
    }

    if ($cotizacion['costo_ayudante'] > 0) {
        $servicios_factura[] = array(
            'cantidad' => 1,
            'descripcion' => 'Ayudante extra',
            'precio_unitario' => $cotizacion['costo_ayudante'],
            'total' => $cotizacion['costo_ayudante']
        );
    }

    // Mostrar todos los servicios
    foreach ($servicios_factura as $servicio) {
        $pdf->Cell(15,6,$servicio['cantidad'],1,0,'C');
        $pdf->Cell(105,6,substr($servicio['descripcion'], 0, 65),1,0,'L');
        $pdf->Cell(30,6,'EUR '.number_format($servicio['precio_unitario'], 2),1,0,'R');
        $pdf->Cell(30,6,'EUR '.number_format($servicio['total'], 2),1,1,'R');
    }

    // Espaciado
    $pdf->Ln(5);

    // Totales
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(120,7,'',0,0);
    $pdf->Cell(30,7,'Base Imponible:',1,0,'L');
    $pdf->Cell(30,7,'EUR '.number_format($base_imponible, 2),1,1,'R');

    $pdf->Cell(120,7,'',0,0);
    $pdf->Cell(30,7,'IVA (21%):',1,0,'L');
    $pdf->Cell(30,7,'EUR '.number_format($iva, 2),1,1,'R');

    // Total
    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(233, 40, 40);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(120,10,'',0,0);
    $pdf->Cell(30,10,'TOTAL:',1,0,'L',true);
    $pdf->Cell(30,10,'EUR '.number_format($total_con_iva, 2),1,1,'R',true);

    // Información de pago
    $pdf->Ln(8);
    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(233, 40, 40);
    $pdf->Cell(0,6,'INFORMACION DE PAGO',0,1);

    $pdf->SetFont('Arial','',9);
    $pdf->SetTextColor(0);

    $metodos_pago = array(
        'paypal' => 'PayPal',
        'destino' => 'Efectivo en destino',
        'redsys' => 'Tarjeta bancaria'
    );

    $pdf->Cell(50,5,'Metodo de pago:',0,0);
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(0,5,$metodos_pago[$cotizacion['metodo_pago']] ?? 'No especificado',0,1);

    $pdf->SetFont('Arial','',9);
    $estados_pago = array(
        'pendiente' => 'Pendiente',
        'pagado' => 'PAGADO',
        'fallido' => 'Fallido',
        'pago_rechazado' => 'Rechazado'
    );

    $pdf->Cell(50,5,'Estado:',0,0);
    $pdf->SetFont('Arial','B',9);
    if ($cotizacion['estado_pago'] == 'pagado') {
        $pdf->SetTextColor(0, 150, 0);
    }
    $pdf->Cell(0,5,$estados_pago[$cotizacion['estado_pago']] ?? 'Pendiente',0,1);
    $pdf->SetTextColor(0);

    if (!empty($cotizacion['codigo_autorizacion_pago'])) {
        $pdf->SetFont('Arial','',9);
        $pdf->Cell(50,5,'Codigo de autorizacion:',0,0);
        $pdf->SetFont('Arial','B',9);
        $pdf->Cell(0,5,$cotizacion['codigo_autorizacion_pago'],0,1);
    }

    if (!empty($cotizacion['tarjeta_ultimos_digitos'])) {
        $pdf->SetFont('Arial','',9);
        $pdf->Cell(50,5,'Tarjeta:',0,0);
        $pdf->SetFont('Arial','B',9);
        $pdf->Cell(0,5,'**** **** **** '.$cotizacion['tarjeta_ultimos_digitos'],0,1);
    }

    // Notas
    $pdf->Ln(8);
    $pdf->SetFont('Arial','I',8);
    $pdf->SetTextColor(100);
    $pdf->MultiCell(0,4,'Gracias por confiar en nuestros servicios. Esta factura es un documento legal y debe conservarse para efectos fiscales. En caso de cualquier discrepancia, por favor contactenos dentro de los 7 dias siguientes a la recepcion de esta factura.');

    // Pie de página legal
    $pdf->Ln(3);
    $pdf->SetFont('Arial','I',7);
    $pdf->MultiCell(0,3,'Portes y Mudanzas Saura - CIF: B-12345678 - Inscrita en el Registro Mercantil de Madrid, Tomo 1234, Folio 56, Hoja M-12345');

    // Salida del PDF
    $filename = 'Factura_'.$numero_factura.'.pdf';
    $pdf->Output('D', $filename);
    
} catch (Exception $e) {
    die("Error al generar el PDF: " . $e->getMessage());
}
?>