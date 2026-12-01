<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../config/conexion.php';
require_once '../includes/funciones.php';

$response = ['status' => 'error', 'message' => 'Solicitud no válida.'];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }

    // Soporta tanto FormData (con imagen) como cuerpo JSON puro
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $datos = json_decode(file_get_contents('php://input'), true) ?? [];
        $archivos = [];
    } else {
        $datos = $_POST;
        $archivos = $_FILES;
    }

    if (empty(trim($datos['codigo_barras'] ?? '')) || empty(trim($datos['nombre'] ?? ''))) {
        throw new Exception('El código de barras y el nombre son obligatorios.');
    }

    if (insertarProducto($conexion, $datos, $archivos)) {
        $response = [
            'status'  => 'success',
            'message' => 'Producto registrado correctamente.'
        ];
    } else {
        $response = [
            'status'  => 'error',
            'message' => 'No se pudo registrar el producto en la base de datos.'
        ];
    }
} catch (mysqli_sql_exception $e) {
    $mensaje = ($e->getCode() === 1062)
        ? 'El código de barras ya existe en el sistema.'
        : 'Error de base de datos: ' . $e->getMessage();
    $response = ['status' => 'error', 'message' => $mensaje];
} catch (Throwable $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

ob_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;