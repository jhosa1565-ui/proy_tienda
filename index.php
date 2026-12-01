<?php
require_once 'config/conexion.php';
require_once 'includes/funciones.php';

$productos = obtenerProductos($conexion);
$categorias = obtenerCategorias($conexion);
$marcas = obtenerMarcas($conexion);

$imagenesCarrusel = [
    "img/1.jpg",
    "img/2.jpg",
    "img/3.jpg"
];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - AJAX</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .carousel-item img {
            height: 380px;
            object-fit: cover;
        }
    </style>
</head>

<body class="bg-light">

    <!-- CARRUSEL -->
    <div class="container my-4">
        <div id="sliderTienda" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach ($imagenesCarrusel as $index =>$img): ?>
                    <button type="button" data-bs-target="#sliderTienda" data-bs-slide-to="<?php echo $index; ?>" 
                        class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach ($imagenesCarrusel as $index =>$img): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="Banner">
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#sliderTienda" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#sliderTienda" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <div class="container py-3">
        <!-- Encabezado con botones de Exportación y Nuevo Producto -->
        <div class="row mb-4 align-items-center g-2">
            <div class="col-md-5">
                <h2 class="fw-bold text-dark"><i class="bi bi-box-seam text-primary"></i> Listado de Productos</h2>
                <p class="text-muted mb-0">Gestión completa asíncrona con AJAX</p>
            </div>
            <div class="col-md-7 text-md-end">
                <div class="d-inline-flex flex-wrap gap-2 justify-content-md-end">
                    <a href="reporte_pdf.php" target="_blank" class="btn btn-danger shadow-sm" id="btnExportarPDF">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Exportar Informe PDF
                    </a>
                    <a href="reporte_excel.php" class="btn btn-success shadow-sm" id="btnExportarExcel">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Exportar Informe Excel
                    </a>
                    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrear">
                        <i class="bi bi-plus-circle-fill me-1"></i> Nuevo Producto
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaProductos" class="table table-hover align-middle w-100">
                        <thead class="table-dark">
                            <tr>
                                <th>Imagen</th>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Marca</th>
                                <th>Precio Venta</th>
                                <th>Stock</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as$prod): ?>
                                <tr id="fila-<?php echo $prod['id']; ?>">
                                    <td>
                                        <img src="img/<?php echo !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'default.png'; ?>"
                                            alt="Producto" class="rounded shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                    </td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($prod['codigo_barras']); ?></span></td>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                                    <td class="text-success fw-bold">$<?php echo number_format($prod['precio_venta'], 2); ?></td>
                                    <td>
                                        <?php if ($prod['stock'] <= 5): ?>
                                            <span class="badge bg-danger"><?php echo htmlspecialchars($prod['stock']); ?> (Bajo)</span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><?php echo htmlspecialchars($prod['stock']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-info text-white btn-ver" data-id="<?php echo $prod['id']; ?>" title="Ver detalle">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning text-white btn-editar" data-id="<?php echo $prod['id']; ?>" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-eliminar" data-id="<?php echo $prod['id']; ?>" title="Eliminar">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL CREAR ================= -->
    <div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formCrear" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="bi bi-plus-circle-fill me-1"></i> Registrar Nuevo Producto</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código de Barras:</label>
                                <input type="text" class="form-control" name="codigo_barras" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción:</label>
                                <textarea class="form-control" name="descripcion" rows="2"></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Precio Compra:</label>
                                <input type="number" step="0.01" class="form-control" name="precio_compra" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Precio Venta:</label>
                                <input type="number" step="0.01" class="form-control" name="precio_venta" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Stock:</label>
                                <input type="number" class="form-control" name="stock" value="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categoría:</label>
                                <select class="form-select" name="categoria_id" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($categorias as$cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marca:</label>
                                <select class="form-select" name="marca_id" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($marcas as$mar): ?>
                                        <option value="<?php echo $mar['id']; ?>"><?php echo htmlspecialchars($mar['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Imagen:</label>
                                <input type="file" class="form-control" name="imagen" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CONTENEDOR PARA MODALES DINÁMICOS (VER Y EDITAR) -->
    <div id="contenedorModalDinamico"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            const tabla = $('#tablaProductos').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                pageLength: 5
            });

            // Aviso amigable al exportar Excel
            $('#btnExportarExcel').on('click', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Generando informe en Excel...',
                    showConfirmButton: false,
                    timer: 2200
                });
            });

            function mostrarValidacion(mensaje) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación',
                    text: mensaje,
                    confirmButtonColor: '#0d6efd'
                });
            }

            function validarFormularioProducto($form) {
                const codigo = $form.find('[name="codigo_barras"]').val().trim();
                const nombre = $form.find('[name="nombre"]').val().trim();
                const precioCompra = parseFloat($form.find('[name="precio_compra"]').val());
                const precioVenta = parseFloat($form.find('[name="precio_venta"]').val());
                const stock = parseInt($form.find('[name="stock"]').val(), 10);
                const categoria = $form.find('[name="categoria_id"]').val();
                const marca = $form.find('[name="marca_id"]').val();
                const archivoInput = $form.find('[name="imagen"]')[0];

                if (!codigo) {
                    mostrarValidacion('Debe ingresar el código de barras.');
                    return false;
                }
                if (!nombre) {
                    mostrarValidacion('Debe ingresar el nombre del producto.');
                    return false;
                }
                if (isNaN(precioCompra) || precioCompra < 0) {
                    mostrarValidacion('Ingrese un precio de compra válido (mayor o igual a 0).');
                    return false;
                }
                if (isNaN(precioVenta) || precioVenta < 0) {
                    mostrarValidacion('Ingrese un precio de venta válido (mayor o igual a 0).');
                    return false;
                }
                if (precioVenta < precioCompra) {
                    mostrarValidacion('El precio de venta no puede ser menor al precio de compra.');
                    return false;
                }
                if (isNaN(stock) || stock < 0) {
                    mostrarValidacion('Ingrese un stock válido (mayor o igual a 0).');
                    return false;
                }
                if (!categoria) {
                    mostrarValidacion('Debe seleccionar una categoría.');
                    return false;
                }
                if (!marca) {
                    mostrarValidacion('Debe seleccionar una marca.');
                    return false;
                }

                if (archivoInput && archivoInput.files && archivoInput.files.length > 0) {
                    const archivo = archivoInput.files[0];
                    const maxBytes = 5 * 1024 * 1024;
                    if (!archivo.type.startsWith('image/')) {
                        mostrarValidacion('El archivo seleccionado debe ser una imagen válida.');
                        return false;
                    }
                    if (archivo.size > maxBytes) {
                        mostrarValidacion('La imagen no debe superar los 5 MB.');
                        return false;
                    }
                }

                return true;
            }

            function prepararEnvio($form) {
                const formEl = $form[0];
                const archivoInput = $form.find('[name="imagen"]')[0];
                const tieneArchivo = archivoInput && archivoInput.files && archivoInput.files.length > 0;

                if (tieneArchivo) {
                    return {
                        data: new FormData(formEl),
                        contentType: false,
                        processData: false
                    };
                }

                const objJSON = {};
                new FormData(formEl).forEach((value, key) => {
                    if (key !== 'imagen') {
                        objJSON[key] = value;
                    }
                });

                return {
                    data: JSON.stringify(objJSON),
                    contentType: 'application/json; charset=utf-8',
                    processData: true
                };
            }

            function manejarErrorAjax(xhr) {
                let detalle = 'Ocurrió un error al comunicarse con el servidor.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    detalle = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    detalle = xhr.responseText.replace(/<[^>]*>?/gm, '').trim().substring(0, 220);
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error del servidor',
                    text: detalle,
                    confirmButtonColor: '#dc3545'
                });
            }

            // 1. CREAR PRODUCTO VÍA AJAX (JSON)
            $('#formCrear').on('submit', function(e) {
                e.preventDefault();
                if (!validarFormularioProducto($(this))) return;

                const envio = prepararEnvio($(this));

                $.ajax({
                    url: 'ajax/guardar_producto.php',
                    type: 'POST',
                    data: envio.data,
                    contentType: envio.contentType,
                    processData: envio.processData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#modalCrear').modal('hide');
                            $('#formCrear')[0].reset();
                            Swal.fire({
                                icon: 'success',
                                title: '¡Guardado!',
                                text: response.message || 'El producto se registró correctamente.',
                                confirmButtonColor: '#0d6efd'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error al guardar',
                                text: response.message || 'No se pudo registrar el producto.',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: manejarErrorAjax
                });
            });

            // 2. ELIMINAR PRODUCTO VÍA AJAX (JSON)
            $(document).on('click', '.btn-eliminar', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: '¿Está seguro de eliminar este producto?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'ajax/eliminar_producto.php',
                            type: 'POST',
                            contentType: 'application/json; charset=utf-8',
                            data: JSON.stringify({ id: id }),
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    const row = $('#fila-' + id);
                                    tabla.row(row).remove().draw(false);
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Eliminado!',
                                        text: response.message || 'El producto fue eliminado correctamente.',
                                        confirmButtonColor: '#0d6efd'
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message || 'No se pudo eliminar el producto.',
                                        confirmButtonColor: '#dc3545'
                                    });
                                }
                            },
                            error: manejarErrorAjax
                        });
                    }
                });
            });

            // 3. ABRIR MODAL VER DETALLE VÍA AJAX (JSON)
            $(document).on('click', '.btn-ver', function() {
                const id = $(this).data('id