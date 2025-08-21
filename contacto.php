<!DOCTYPE html>
<html>
<head>
    <title>Página de Contacto</title>
    <link rel="stylesheet" type="text/css" href="css/estilos.css">
    
    <style>
        /* General */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    color: #333;
}

h1, h2 {
    text-align: center;
    color: #444;
}

/* Header */
header {
    background-color: #ffcc00;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 2px solid #e6b800;
}

header .logo {
    border-radius: 50%;
}

header h1 {
    margin: 0;
    font-size: 24px;
    color: #333;
}

header nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 15px;
}

header nav ul li {
    display: inline;
}

header nav ul li a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

header nav ul li a:hover {
    background-color: #e6b800;
    color: #fff;
}

/* Formulario de contacto */
.contacto {
    max-width: 600px;
    margin: 20px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.contacto h2 {
    margin-bottom: 20px;
    color: #444;
}

.contacto form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contacto form label {
    font-weight: bold;
    color: #555;
}

.contacto form input[type="text"],
.contacto form input[type="email"],
.contacto form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 14px;
}

.contacto form button {
    background-color: #ffcc00;
    color: #333;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.contacto form button:hover {
    background-color: #e6b800;
    color: #fff;
}

/* Footer */
footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px;
    margin-top: 20px;
}

footer p {
    margin: 5px 0;
}

footer a {
    color: #ffcc00;
    text-decoration: none;
    font-weight: bold;
}

footer a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .contacto {
        width: 90%;
    }

    header nav ul {
        flex-direction: column;
        gap: 10px;
    }
}

    </style>
</head>
<body>
    <header>
        <img src="imagenes/P1.png" alt="Logo" class="logo" style="width: 50px; height: 50px;"><h1>Joyeria El Orfebre</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li> 
            
            
            </ul>
        </nav>
    </header>
    <div class="contacto">
        <h2>Formulario de Contacto</h2>
        <?php
        // Establecer la conexión con la base de datos
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "tienda";

        $conn = new mysqli($servername, $username, $password, $database);
        if ($conn->connect_error) {
            die("Error al conectar con la base de datos: " . $conn->connect_error);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Obtener los datos del formulario
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $mensaje = $_POST['mensaje'];
            
            // Insertar los datos en la base de datos
            $sql = "INSERT INTO tabla_contactos (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";

            if ($conn->query($sql) === TRUE) {
                // Mostrar la alerta de mensaje enviado
                echo '<script>alert("Mensaje enviado"); window.location.href = "index.php";</script>';
            } else {
                echo "Error al guardar el mensaje en la base de datos: " . $conn->error;
            }
        }

        // Cerrar la conexión con la base de datos
        $conn->close();
        ?>
        <form method="POST" action="">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="4" required></textarea>
            
            <button type="submit">Enviar</button>
        </form>
    </div>
    <footer>
    <p>Nombre Elver Pineda</p>
    <p>correo de contacto #</p>
    <p>Numero al cual dirigirte #</p>
    <p>Direccion  calle: </p>
</footer>
</body>
</html>