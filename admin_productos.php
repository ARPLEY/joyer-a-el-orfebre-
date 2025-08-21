<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Conexión a la base de datos
$host = 'localhost';
$dbname = 'tienda';
$username_db = 'root';
$password_db = '';
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $pdo->prepare("DELETE FROM productos WHERE id = ?")->execute([$id]);
    header("Location: admin_productos.php");
    exit;
}

// Agregar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre']) && !isset($_POST['editar_id'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $imagen = null;

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreImagen = uniqid() . '_' . $_FILES['imagen']['name'];
        $rutaImagen = 'imagenes/' . $nombreImagen;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen);
        $imagen = $rutaImagen;
    }

    $pdo->prepare("INSERT INTO productos (nombre, precio, categoria, descripcion, imagen) VALUES (?, ?, ?, ?, ?)")
        ->execute([$nombre, $precio, $categoria, $descripcion, $imagen]);
    header("Location: admin_productos.php");
    exit;
}

// Editar producto (mostrar datos en el formulario)
$productoEditar = null;
if (isset($_GET['editar'])) {
    $idEditar = intval($_GET['editar']);
    $stmtEditar = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmtEditar->execute([$idEditar]);
    $productoEditar = $stmtEditar->fetch(PDO::FETCH_ASSOC);
}

// Guardar cambios de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_id'])) {
    $id = $_POST['editar_id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreImagen = uniqid() . '_' . $_FILES['imagen']['name'];
        $rutaImagen = 'imagenes/' . $nombreImagen;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen);
        $pdo->prepare("UPDATE productos SET nombre=?, precio=?, categoria=?, descripcion=?, imagen=? WHERE id=?")
            ->execute([$nombre, $precio, $categoria, $descripcion, $rutaImagen, $id]);
    } else {
        $pdo->prepare("UPDATE productos SET nombre=?, precio=?, categoria=?, descripcion=? WHERE id=?")
            ->execute([$nombre, $precio, $categoria, $descripcion, $id]);
    }
    header("Location: admin_productos.php");
    exit;
}

// Listar productos
$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestion De Productos</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        form {
            background: #fff;
            max-width: 500px;
            margin: 20px auto 30px auto;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        form input[type="text"],
        form input[type="number"],
        form input[type="file"] {
            width: 100%;
            padding: 8px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form button {
            background: #4caf50;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        form button:hover {
            background: #388e3c;
        }
        form a {
            margin-left: 15px;
            color: #e53935;
            text-decoration: none;
        }
        table {
            width: 95%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        th, td {
            padding: 12px 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #4caf50;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        img {
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.10);
        }
        a {
            color: #1976d2;
            text-decoration: none;
            margin: 0 5px;
        }
        a:hover {
            text-decoration: underline;
        }
        .volver {
            display: block;
            width: 180px;
            margin: 20px auto;
            background: #1976d2;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            border-radius: 4px;
            text-decoration: none;
        }
        .volver:hover {
            background: #125ea2;
        }
    </style>
</head>
<body>
    <h1>Gestion De Joyas</h1>
    <h2><?php echo $productoEditar ? 'Editar Producto' : 'Agregar Joya'; ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($productoEditar): ?>
            <input type="hidden" name="editar_id" value="<?php echo $productoEditar['id']; ?>">
        <?php endif; ?>
        <input type="text" name="nombre" placeholder="Nombre" required value="<?php echo $productoEditar['nombre'] ?? ''; ?>">
        <input type="number" step="0.01" name="precio" placeholder="Precio" required value="<?php echo $productoEditar['precio'] ?? ''; ?>">
        <input type="text" name="categoria" placeholder="Categoría" required value="<?php echo $productoEditar['categoria'] ?? ''; ?>">
        <input type="text" name="descripcion" placeholder="Descripción" required value="<?php echo $productoEditar['descripcion'] ?? ''; ?>">
        <input type="file" name="imagen" <?php echo $productoEditar ? '' : 'required'; ?>>
        <button type="submit"><?php echo $productoEditar ? 'Guardar Cambios' : 'Agregar'; ?></button>
        <?php if ($productoEditar): ?>
            <a href="admin_productos.php">Cancelar</a>
        <?php endif; ?>
    </form>
    <h2>Lista De Inventario De Las Joyas </h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Descripción</th><th>Imagen</th><th>Acciones</th>
        </tr>
        <?php foreach ($productos as $prod): ?>
        <tr>
            <td><?php echo $prod['id']; ?></td>
            <td><?php echo $prod['nombre']; ?></td>
            <td><?php echo number_format($prod['precio'], 2, ',', '.'); ?></td>
            <td><?php echo $prod['categoria']; ?></td>
            <td><?php echo $prod['descripcion']; ?></td>
            <td>
                <?php if ($prod['imagen']): ?>
                    <img src="<?php echo $prod['imagen']; ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="?eliminar=<?php echo $prod['id']; ?>" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
                <a href="?editar=<?php echo $prod['id']; ?>">Editar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="index.php" class="volver">volver a la tienda</a>
</body>
</html>