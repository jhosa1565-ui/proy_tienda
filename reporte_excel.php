<?php
require_once 'config/conexion.php';
require_once 'includes/funciones.php';

date_default_timezone_set('America/Guayaquil');
$productos = obtenerProductos($conexion);

// ================= DATOS DE LA EMPRESA =================
$empresa = [
    'nombre'    => 'TECHSTORE ECUADOR S.A.',
    'eslogan'   => 'Soluciones Tecnológicas, Electrodomésticos y Accesorios',
    'ruc'       => '1091784523001',
    'direccion' => 'Av. Mariano Acosta y Eloy Alfaro, Ibarra - Ecuador',
    'telefono'  => '+593 99 452 8190 / (06) 295-4120',
    'correo'    => 'ventas@techstore-ec.com'
];

// Ruta del logo (coloca tu logo en img/logo.png o cambia el nombre aquí)
$rutaLogo = __DIR__ . '/img/logo.png';
if (!file_exists($rutaLogo)) {
    $rutaLogo = __DIR__ . '/img/default.png';
}

$logoBase64 = '';
if (file_exists($rutaLogo)) {
    $ext = strtolower(pathinfo($rutaLogo, PATHINFO_EXTENSION));
    $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : (($ext === 'webp') ? 'image/webp' : 'image/png');
    $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($rutaLogo));
}

$nombreArchivo = 'informe_productos_' . date('Y-m-d_His') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF"; // BOM UTF-8 para tildes y eñes

$totalUnidades = 0;
$totalValorCompra = 0;
$totalValorVenta = 0;
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table {
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 10.5pt;
        }
        .cabecera-logo {
            background-color: #0f172a;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #0f172a;
        }
        .cabecera-nombre {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 16pt;
            font-weight: bold;
            text-align: left;
            padding-left: 10px;
            border: 1px solid #0f172a;
        }
        .cabecera-eslogan {
            background-color: #1e3a8a;
            color: #e2e8f0;
            font-size: 10pt;
            font-style: italic;
            text-align: left;
            padding-left: 10px;
            border: 1px solid #1e3a8a;
        }
        .cabecera-datos {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 9.5pt;
            text-align: left;
            padding-left: 10px;
            border: 1px solid #1e3a8a;
        }
        .cabecera-reporte {
            background-color: #3b82f6;
            color: #ffffff;
            font-size: 11pt;
            font-weight: bold;
            text-align: center;
            border: 1px solid #1e3a8a;
        }
        .cabecera-fecha {
            background-color: #e2e8f0;
            color: #1e293b;
            font-size: 9.5pt;
            text-align: right;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #000000;
            padding: 8px;
            text-align: center;
        }
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .moneda {
            mso-number-format: "$#,##0.00";
            text-align: right;
        }
        .entero {
            mso-number-format: "#,##0";
            text-align: center;
        }
        .texto {
            mso-number-format: "\@";
        }
        .bajo {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: bold;
        }
        .fila-total td {
            background-color: #dbeafe;
            color: #0f172a;
            font-weight: bold;
            border-top: 2px solid #1e3a8a;
            border-bottom: 2px solid #1e3a8a;
        }
    </style>
</head>
<body>
    <table>
        <!-- ENCABEZADO CORPORATIVO CON LOGO -->
        <tr style="height: 30px;">
            <td colspan="2" rowspan="3" class="cabecera-logo">
                <?php if ($logoBase64 !== ''): ?>
                    <img src="<?php echo $logoBase64; ?>" width="68" height="68" alt="Logo" />
                <?php endif; ?>
            </td>
            <td colspan="5" class="cabecera-nombre"><?php echo htmlspecialchars($empresa['nombre']); ?></td>
            <td colspan="3" class="cabecera-reporte">INFORME DE INVENTARIO</td>
        </tr>
        <tr style="height: 22px;">
            <td colspan="5" class="cabecera-eslogan"><?php echo htmlspecialchars($empresa['eslogan']); ?></td>
            <td colspan="3" class="cabecera-fecha"><strong>Código:</strong> INF-<?php echo date('Ymd'); ?></td>
        </tr>
        <tr style="height: 24px;">
            <td colspan="5" class="cabecera-datos">
                RUC: <?php echo htmlspecialchars($empresa['ruc']); ?> | Tel: <?php echo htmlspecialchars($empresa['telefono']); ?> | <?php echo htmlspecialchars($empresa['direccion']); ?>
            </td>
            <td colspan="3" class="cabecera-fecha"><strong>Fecha:</strong> <?php echo date('d/m/Y H:i'); ?></td>
        </tr>
        <tr>
            <td colspan="10" style="height: 8px; border: none;"></td>
        </tr>

        <!-- CABECERAS DE LA TABLA -->
        <tr>
            <th>#</th>
            <th>Código de Barras</th>
            <th>Nombre del Producto</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Marca</th>
            <th>Precio Compra</th>
            <th>Precio Venta</th>
            <th>Stock</th>
            <th>Valor Total Venta</th>
        </tr>
        <?php foreach ($productos as $i => $prod): 
            $stock = (int)$prod['stock'];
            $pCompra = (float)$prod['precio_compra'];
            $pVenta = (float)$prod['precio_venta'];
            $subtotalVenta = $pVenta * $stock;

            $totalUnidades += $stock;
            $totalValorCompra += ($pCompra * $stock);
            $totalValorVenta += $subtotalVenta;
        ?>
            <tr>
                <td class="entero"><?php echo $i + 1; ?></td>
                <td class="texto"><?php echo htmlspecialchars($prod['codigo_barras']); ?></td>
                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                <td><?php echo htmlspecialchars($prod['descripcion']); ?></td>
                <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                <td class="moneda"><?php echo $pCompra; ?></td>
                <td class="moneda"><?php echo $pVenta; ?></td>
                <td class="entero <?php echo ($stock <= 5) ? 'bajo' : ''; ?>"><?php echo $stock; ?></td>
                <td class="moneda"><?php echo $subtotalVenta; ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="fila-total">
            <td colspan="6" style="text-align: right;">TOTALES GENERALES:</td>
            <td class="moneda"><?php echo $totalValorCompra; ?></td>
            <td></td>
            <td class="entero"><?php echo $totalUnidades; ?></td>
            <td class="moneda"><?php echo $totalValorVenta; ?></td>
        </tr>
    </table>
</body>
</html>