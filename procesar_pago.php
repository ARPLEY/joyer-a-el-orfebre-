<?php
session_start();

// Verificar si la sesión está activa y el cliente_id está definido
if (!isset($_SESSION['carrito']) || !isset($_SESSION['cliente_id'])) {
    // Redirigir a la página de productos o al inicio de sesión según sea necesario
    header("Location: productos.php"); // O header("Location: login.php");
    exit();
}

// Obtener los productos del carrito para el cliente actual
$productosCarrito = $_SESSION['carrito'];

// Insertar la compra en la tabla "compras" de la base de datos
$host = 'localhost';
$dbname = 'tienda';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener el cliente_id (asumiendo que lo tienes almacenado en alguna variable o función)
    $clienteId = $_SESSION['cliente_id']; // Reemplaza $_SESSION['cliente_id'] con la forma correcta de obtener el cliente_id

    // Obtener la fecha actual
    $fecha = date("Y-m-d");

    $numeroTarjeta = $_POST['numero_tarjeta'];  
    $nombreTitular = $_POST['nombre_titular'];
    $fechaVencimiento = $_POST['fecha_vencimiento'];
    $codigoSeguridad= $_POST['codigo_seguridad'];


    // Preparar la consulta de inserción
    $query = "INSERT INTO pagos (numero_tarjeta, nombre_titular, fecha_vencimiento, codigo_seguridad) 
              VALUES (:numeroTarjeta, :nombreTitular, :fechaVencimiento, :codigoSeguridad)";
    $stmt = $conn->prepare($query);

    // Vincular los valores a los marcadores de posición
    $stmt->bindParam(':numeroTarjeta', $numeroTarjeta);
    $stmt->bindParam(':nombreTitular', $nombreTitular);
    $stmt->bindParam(':fechaVencimiento', $fechaVencimiento);
    $stmt->bindParam(':codigoSeguridad', $codigoSeguridad);

    // Ejecutar la consulta de inserción
    $stmt->execute();

    // Redirigir al usuario a la página de éxito de pago
    header("Location: pago.php");
    exit();
} catch (PDOException $e) {
    echo "Error de conexión a la base de datos: " . $e->getMessage();
    exit();
}
?>