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
    'correo'    => 'ventas@techstore-ec.com',
    'web'       => 'www.techstore-ec.com'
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

// ================= CÁLCULOS DEL RESUMEN =================
$totalProductos = count($productos);
$totalUnidades = 0;
$valorCompraTotal = 0;
$valorVentaTotal = 0;
$stockBajo = 0;

foreach ($productos as $p) {
    $stock = (int)$p['stock'];
    $pCompra = (float)$p['precio_compra'];
    $pVenta = (float)$p['precio_venta'];

    $totalUnidades += $stock;
    $valorCompraTotal += ($pCompra * $stock);
    $valorVentaTotal += ($pVenta * $stock);
    if ($stock <= 5) {
        $stockBajo++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe de Inventario - PDF</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        body {
            margin: 22px;
            color: #1f2937;
            background: #ffffff;
            font-size: 12px;
        }
        .barra-acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 16px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-pdf {
            background: #dc3545;
            color: #fff;
        }
        .btn-volver {
            background: #6c757d;
            color: #fff;
        }

        /* ENCABEZADO CORPORATIVO */
        .cabecera-empresa {
            display: table;
            width: 100%;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 16px;
        }
        .col-logo {
            display: table-cell;
            width: 90px;
            vertical-align: middle;
        }
        .caja-logo {
            width: 76px;
            height: 76px;
            background: #ffffff;
            border-radius: 10px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .caja-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .col-empresa {
            display: table-cell;
            vertical-align: middle;
            padding-left: 14px;
        }
        .col-empresa h2 {
            margin: 0;
            font-size: 19px;
            letter-spacing: 0.5px;
            color: #ffffff;
        }
        .col-empresa .eslogan {
            margin: 2px 0 6px;
            font-size: 11px;
            color: #cbd5e1;
        }
        .col-empresa .datos-contacto {
            font-size: 10.5px;
            line-height: 1.45;
            color: #e2e8f0;
        }
        .col-doc {
            display: table-cell;
            width: 210px;
            vertical-align: middle;
            text-align: right;
            border-left: 1px solid rgba(255, 255, 255, 0.25);
            padding-left: 14px;
        }
        .badge-doc {
            display: inline-block;
            background: #3b82f6;
            color: #ffffff;
            font-weight: 700;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 6px;
            letter-spacing: 0.4px;
        }
        .col-doc .meta-doc {
            font-size: 10.5px;
            line-height: 1.5;
            color: #f1f5f9;
        }

        /* TARJETAS RESUMEN */
        .resumen {
            display: table;
            width: 100%;
            margin-bottom: 16px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }
        .tarjeta {
            display: table-cell;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #1e3a8a;
            border-radius: 6px;
            padding: 9px 10px;
            text-align: center;
        }
        .tarjeta .titulo {
            font-size: 10px;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 4px;
        }
        .tarjeta .valor {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        /* TABLA DE DATOS */
        table.datos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.datos th {
            background-color: #1e293b;
            color: #ffffff;
            padding: 8px 6px;
            text-align: left;
            font-size: 11px;
        }
        table.datos td {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 6px;
            vertical-align: middle;
        }
        table.datos tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .num {
            text-align: right;
        }
        .centro {
            text-align: center;
        }
        .alerta-stock {
            color: #dc2626;
            font-weight: 700;
        }
        .ok-stock {
            color: #16a34a;
            font-weight: 700;
        }
        tfoot td {
            background: #e0e7ff;
            font-weight: 700;
            border-top: 2px solid #1e3a8a;
            padding: 8px 6px;
        }
        .pie {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            font-size: 10px;
            color: #64748b;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            .barra-acciones {
                display: none;
            }
            body {
                margin: 10px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="barra-acciones">
        <button onclick="window.print()" class="btn btn-pdf">Guardar como PDF / Imprimir</button>
        <a href="index.php" class="btn btn-volver">Volver al Sistema</a>
    </div>

    <!-- ENCABEZADO DE LA EMPRESA CON LOGO -->
    <div class="cabecera-empresa">
        <div class="col-logo">
            <div class="caja-logo">
                <?php if ($logoBase64 !== ''): ?>
                    <img src="<?php echo $logoBase64; ?>" alt="Logo Empresa">
                <?php else: ?>
                    <svg width="56" height="56" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <rect width="64" height="64" rx="12" fill="#1e3a8a"/>
                        <text x="32" y="40" font-size="24" font-weight="bold" fill="#ffffff" text-anchor="middle" font-family="Arial">TS</text>
                    </svg>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-empresa">
            <h2><?php echo htmlspecialchars($empresa['nombre']); ?></h2>
            <div class="eslogan"><?php echo htmlspecialchars($empresa['eslogan']); ?></div>
            <div class="datos-contacto">
                <strong>RUC:</strong> <?php echo htmlspecialchars($empresa['ruc']); ?> &nbsp;|&nbsp;
                <strong>Tel:</strong> <?php echo htmlspecialchars($empresa['telefono']); ?><br>
                <strong>Dirección:</strong> <?php echo htmlspecialchars($empresa['direccion']); ?><br>
                <strong>Correo:</strong> <?php echo htmlspecialchars($empresa['correo']); ?> &nbsp;|&nbsp;
                <strong>Web:</strong> <?php echo htmlspecialchars($empresa['web']); ?>
            </div>
        </div>
        <div class="col-doc">
            <div class="badge-doc">INFORME DE INVENTARIO</div>
            <div class="meta-doc">
                <strong>Código Reporte:</strong> INF-<?php echo date('Ymd'); ?><br>
                <strong>Fecha Emisión:</strong> <?php echo date('d/m/Y'); ?><br>
                <strong>Hora Emisión:</strong> <?php echo date('H:i:s'); ?><br>
                <strong>Total Ítems:</strong> <?php echo $totalProductos; ?>
            </div>
        </div>
    </div>

    <!-- RESUMEN EJECUTIVO -->
    <div class="resumen">
        <div class="tarjeta">
            <div class="titulo">Productos Registrados</div>
            <div class="valor"><?php echo $totalProductos; ?></div>
        </div>
        <div class="tarjeta">
            <div class="titulo">Unidades en Stock</div>
            <div class="valor"><?php echo number_format($totalUnidades); ?></div>
        </div>
        <div class="tarjeta">
            <div class="titulo">Valorización (Compra)</div>
            <div class="valor">$<?php echo number_format($valorCompraTotal, 2); ?></div>
        </div>
        <div class="tarjeta">
            <div class="titulo">Valorización (Venta)</div>
            <div class="valor">$<?php echo number_format($valorVentaTotal, 2); ?></div>
        </div>
        <div class="tarjeta">
            <div class="titulo">Productos Stock Bajo (&le;5)</div>
            <div class="valor" style="color: #dc2626;"><?php echo $stockBajo; ?></div>
        </div>
    </div>

    <!-- TABLA DE PRODUCTOS -->
    <table class="datos">
        <thead>
            <tr>
                <th>#</th>
                <th>Código</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th class="num">P. Compra</th>
                <th class="num">P. Venta</th>
                <th class="centro">Stock</th>
                <th class="num">Subtotal Venta</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="9" class="centro">No existen productos registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos as $i => $prod): 
                    $subtotal = (float)$prod['precio_venta'] * (int)$prod['stock'];
                ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($prod['codigo_barras']); ?></td>
                        <td><strong><?php echo htmlspecialchars($prod['nombre']); ?></strong></td>
                        <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                        <td class="num">$<?php echo number_format((float)$prod['precio_compra'], 2); ?></td>
                        <td class="num">$<?php echo number_format((float)$prod['precio_venta'], 2); ?></td>
                        <td class="centro <?php echo ((int)$prod['stock'] <= 5) ? 'alerta-stock' : 'ok-stock'; ?>">
                            <?php echo (int)$prod['stock']; ?>
                        </td>
                        <td class="num">$<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="num">TOTALES GENERALES DEL INVENTARIO:</td>
                <td class="centro"><?php echo number_format($totalUnidades); ?></td>
                <td class="num">$<?php echo number_format($valorVentaTotal, 2); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="pie">
        <span><?php echo htmlspecialchars($empresa['nombre']); ?> - Documento interno de control de inventario</span>
        <span>Generado el <?php echo date('d/m/Y H:i'); ?></span>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>