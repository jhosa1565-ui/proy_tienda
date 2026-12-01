<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../config/conexion.php';
require_once '../includes/funciones.php';

$tipo = $_GET['tipo'] ?? '';
$id   = (int)($_GET['id'] ?? 0);

$categorias = obtenerCategorias($conexion);
$marcas     = obtenerMarcas($conexion);

if ($tipo === 'ver') {
    $prod = obtenerProductoDetallePorId($conexion, $id);
    if (!$prod) {
        ob_clean();
        echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    ?>
    <div class="modal fade" id="modalVer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-eye-fill me-1"></i> Detalle del Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center mb-3">
                            <img src="img/<?php echo !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'default.png'; ?>"
                                class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;">
                        </div>
                        <div class="col-md-8">
                            <p><strong>Código:</strong> <span class="badge bg-secondary"><?php echo htmlspecialchars($prod['codigo_barras']); ?></span></p>
                            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($prod['nombre']); ?></p>
                            <p><strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($prod['descripcion'])); ?></p>
                            <p><strong>Precio Venta:</strong> <span class="text-success fw-bold">$<?php echo number_format($prod['precio_venta'], 2); ?></span></p>
                            <p><strong>Stock:</strong> <?php echo htmlspecialchars($prod['stock']); ?></p>
                            <p><strong>Categoría:</strong> <?php echo htmlspecialchars($prod['categoria']); ?></p>
                            <p><strong>Marca:</strong> <?php echo htmlspecialchars($prod['marca']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_clean();
    echo json_encode(['status' => 'success', 'html' => $html], JSON_UNESCAPED_UNICODE);
    exit;

} elseif ($tipo === 'editar') {
    $prod = obtenerProductoPorId($conexion, $id);
    if (!$prod) {
        ob_clean();
        echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    ?>
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditar" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                    <input type="hidden" name="imagen_actual" value="<?php echo htmlspecialchars($prod['imagen']); ?>">

                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title"><i class="bi bi-pencil-square me-1"></i> Editar Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código de Barras:</label>
                                <input type="text" class="form-control" name="codigo_barras" value="<?php echo htmlspecialchars($prod['codigo_barras']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" value="<?php echo htmlspecialchars($prod['nombre']); ?>" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción:</label>
                                <textarea class="form-control" name="descripcion" rows="2"><?php echo htmlspecialchars($prod['descripcion']); ?></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Precio Compra:</label>
                                <input type="number" step="0.01" class="form-control" name="precio_compra" value="<?php echo $prod['precio_compra']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Precio Venta:</label>
                                <input type="number" step="0.01" class="form-control" name="precio_venta" value="<?php echo $prod['precio_venta']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Stock:</label>
                                <input type="number" class="form-control" name="stock" value="<?php echo $prod['stock']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categoría:</label>
                                <select class="form-select" name="categoria_id" required>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $prod['categoria_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marca:</label>
                                <select class="form-select" name="marca_id" required>
                                    <?php foreach ($marcas as $mar): ?>
                                        <option value="<?php echo $mar['id']; ?>" <?php echo ($mar['id'] == $prod['marca_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($mar['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Imagen Actual:</label><br>
                                <img src="img/<?php echo !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'default.png'; ?>" class="rounded mb-2" style="width: 60px; height: 60px; object-fit: cover;"><br>
                                <label class="form-label">Cambiar Imagen (Opcional):</label>
                                <input type="file" class="form-control" name="imagen" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning text-white">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_clean();
    echo json_encode(['status' => 'success', 'html' => $html], JSON_UNESCAPED_UNICODE);
    exit;
}

ob_clean();
echo json_encode(['status' => 'error', 'message' => 'Tipo de modal inválido'], JSON_UNESCAPED_UNICODE);
exit;