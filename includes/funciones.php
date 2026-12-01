<?php
// Obtener ruta absoluta de la carpeta img/
function obtenerRutaCarpetaImg() {
    $ruta = realpath(__DIR__ . '/../img');
    return ($ruta !== false) ? $ruta . DIRECTORY_SEPARATOR : __DIR__ . '/../img/';
}

// Obtener todos los productos con sus relaciones
function obtenerProductos($conexion) {
    $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca 
            FROM productos p
            INNER JOIN categorias c ON p.categoria_id = c.id
            INNER JOIN marcas m ON p.marca_id = m.id
            ORDER BY p.id DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Obtener detalle completo de un producto por ID (con nombres de categoría y marca)
function obtenerProductoDetallePorId($conexion, $id) {
    $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca 
            FROM productos p
            INNER JOIN categorias c ON p.categoria_id = c.id
            INNER JOIN marcas m ON p.marca_id = m.id
            WHERE p.id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener un producto por su ID
function obtenerProductoPorId($conexion, $id) {
    $sql = "SELECT * FROM productos WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Listar categorías
function obtenerCategorias($conexion) {
    $stmt = $conexion->query("SELECT * FROM categorias");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Listar marcas
function obtenerMarcas($conexion) {
    $stmt = $conexion->query("SELECT * FROM marcas");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Insertar nuevo producto
function insertarProducto($conexion, $post, $file) {
    $carpetaImg = obtenerRutaCarpetaImg();
    $nombre_imagen = 'default.png';

    if (!is_dir($carpetaImg)) {
        mkdir($carpetaImg, 0775, true);
    }

    if (isset($file['imagen']) && $file['imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $permitidas, true)) {
            throw new Exception('Formato de imagen no permitido. Usa JPG, PNG, WEBP o GIF.');
        }

        $nombre_imagen = uniqid('prod_') . '.' . $ext;
        if (!move_uploaded_file($file['imagen']['tmp_name'], $carpetaImg . $nombre_imagen)) {
            throw new Exception('No se pudo guardar la imagen en la carpeta img/.');
        }
    }

    $sql = "INSERT INTO productos (codigo_barras, nombre, descripcion, precio_compra, precio_venta, stock, categoria_id, marca_id, imagen) 
            VALUES (:codigo_barras, :nombre, :descripcion, :precio_compra, :precio_venta, :stock, :categoria_id, :marca_id, :imagen)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':codigo_barras', $post['codigo_barras']);
    $stmt->bindParam(':nombre', $post['nombre']);
    $stmt->bindParam(':descripcion', $post['descripcion']);
    $stmt->bindParam(':precio_compra', $post['precio_compra']);
    $stmt->bindParam(':precio_venta', $post['precio_venta']);
    $stmt->bindParam(':stock', $post['stock'], PDO::PARAM_INT);
    $stmt->bindParam(':categoria_id', $post['categoria_id'], PDO::PARAM_INT);
    $stmt->bindParam(':marca_id', $post['marca_id'], PDO::PARAM_INT);
    $stmt->bindParam(':imagen', $nombre_imagen);

    return $stmt->execute();
}

// Actualizar producto
function actualizarProducto($conexion, $post, $file) {
    $carpetaImg = obtenerRutaCarpetaImg();
    $id = (int)$post['id'];

    $prodActual = obtenerProductoPorId($conexion, $id);
    $imagenAnterior = !empty($post['imagen_actual'])
        ? basename($post['imagen_actual'])
        : (!empty($prodActual['imagen']) ? basename($prodActual['imagen']) : 'default.png');

    $nombre_imagen = $imagenAnterior;

    if (!is_dir($carpetaImg)) {
        mkdir($carpetaImg, 0775, true);
    }

    if (isset($file['imagen']) && $file['imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $permitidas, true)) {
            throw new Exception('Formato de imagen no permitido. Usa JPG, PNG, WEBP o GIF.');
        }

        $nuevoNombre = uniqid('prod_') . '.' . $ext;
        if (!move_uploaded_file($file['imagen']['tmp_name'], $carpetaImg . $nuevoNombre)) {
            throw new Exception('No se pudo actualizar la imagen en la carpeta img/.');
        }

        $nombre_imagen = $nuevoNombre;

        $rutaAnterior = $carpetaImg . $imagenAnterior;
        if ($imagenAnterior !== 'default.png' && is_file($rutaAnterior)) {
            @unlink($rutaAnterior);
        }
    }

    $sql = "UPDATE productos SET 
            codigo_barras = :codigo_barras, 
            nombre = :nombre, 
            descripcion = :descripcion, 
            precio_compra = :precio_compra, 
            precio_venta = :precio_venta, 
            stock = :stock, 
            categoria_id = :categoria_id, 
            marca_id = :marca_id, 
            imagen = :imagen 
            WHERE id = :id";
            
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':codigo_barras', $post['codigo_barras']);
    $stmt->bindParam(':nombre', $post['nombre']);
    $stmt->bindParam(':descripcion', $post['descripcion']);
    $stmt->bindParam(':precio_compra', $post['precio_compra']);
    $stmt->bindParam(':precio_venta', $post['precio_venta']);
    $stmt->bindParam(':stock', $post['stock'], PDO::PARAM_INT);
    $stmt->bindParam(':categoria_id', $post['categoria_id'], PDO::PARAM_INT);
    $stmt->bindParam(':marca_id', $post['marca_id'], PDO::PARAM_INT);
    $stmt->bindParam(':imagen', $nombre_imagen);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}

// Eliminar producto
function eliminarProducto($conexion, $id) {
    $carpetaImg = obtenerRutaCarpetaImg();
    $prod = obtenerProductoPorId($conexion, $id);
    if ($prod) {
        $imgNombre = basename($prod['imagen'] ?? '');
        $rutaImg = $carpetaImg . $imgNombre;
        if (!empty($imgNombre) && $imgNombre !== 'default.png' && is_file($rutaImg)) {
            @unlink($rutaImg);
        }
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    return false;
}

// Contar el total de productos para la paginación
function contarProductos($conexion) {
    $stmt = $conexion->query("SELECT COUNT(*) AS total FROM productos");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado['total'];
}

// Obtener productos paginados
function obtenerProductosPaginados($conexion, $inicio, $porPagina) {
    $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca 
            FROM productos p
            INNER JOIN categorias c ON p.categoria_id = c.id
            INNER JOIN marcas m ON p.marca_id = m.id
            ORDER BY p.id DESC 
            LIMIT :inicio, :porPagina";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':inicio', $inicio, PDO::PARAM_INT);
    $stmt->bindParam(':porPagina', $porPagina, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}