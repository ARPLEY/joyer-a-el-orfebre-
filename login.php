<?php
session_start();

// Verificar si el formulario de inicio de sesión ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener las credenciales ingresadas en el formulario
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    // Realizar la conexión a la base de datos (cambia los valores según tu configuración)
    $host = 'localhost';
    $dbname = 'tienda';
    $username_db = 'root';
    $password_db = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Consultar la tabla de clientes para verificar las credenciales
        $stmt = $pdo->prepare('SELECT id, nombre, rol FROM clientes WHERE email = :email AND contrasena = :contrasena');
        $stmt->execute(array(':email' => $email, ':contrasena' => $contrasena));

        if ($stmt->rowCount() === 1) {
            // Las credenciales son válidas, establecer las variables de sesión
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['cliente_id'] = $row['id'];
            $_SESSION['cliente_nombre'] = $row['nombre'];
            $_SESSION['rol'] = $row['rol']; // Guardar el rol en la sesión

            // Redirigir según el rol
            if ($row['rol'] === 'admin') {
                header('Location: admin_productos.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Credenciales inválidas'; // Mensaje de error para mostrar en el formulario
        }
    } catch (PDOException $e) {
        echo 'Error de conexión a la base de datos: ' . $e->getMessage();
    }
}

// Cerrar sesión
if(isset($_SESSION['cliente_email'])){
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="css/style in .css">
</head>
<body>
    <div class="container">
    <h2>Iniciar sesión</h2>
    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } ?>

    <div class="form-box">  <!- Nuevo div que envuelve el formulario ->
    <form method="POST" action="">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>
        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required><br>
        <button type="submit">Iniciar sesión</button>
    </form>
    </div>
    <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
    <p><a href="index.php?logout=true">Cerrar sesión</a></p>
</div>
    
</body>
</html>