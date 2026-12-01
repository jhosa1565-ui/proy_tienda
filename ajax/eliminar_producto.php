<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../config/conexion.php';
require_once '../includes/funciones.php';

$response = ['status' => 'error', 'message' => 'ID no recibido.'];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }

    // Lee el JSON enviado desde el cliente (o fallback a $_POST)
    $input = json_decode(file_get_contents('php://input'), true);
    $id = isset($input['id']) ? (int)$input['id'] : (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        throw new Exception('ID de producto inválido.');
    }

    if (eliminarProducto($conexion, $id)) {
        $response = [
            'status'  => 'success',
            'message' => 'Producto eliminado correctamente.',
            'id'      => $id
        ];
    } else {
        $response = [
            'status'  => 'error',
            'message' => 'No se pudo eliminar el producto.'
        ];
    }
} catch (Throwable $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

ob_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;