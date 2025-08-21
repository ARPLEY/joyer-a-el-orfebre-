<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link rel="stylesheet" type="text/css" href="css/estilo_p.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script>
        function agregarAlCarrito(productoId, precio, nombre, imagen) {
            var form = document.createElement("form");
            form.method = "post";
            form.action = "carrito.php";

                    var campos = {
                producto_id: productoId,
                nombre: nombre,
                precio: precio,
                imagen: imagen,
                cantidad: 1
            };

            for (var key in campos) {
                var input = document.createElement("input");
                input.type = "hidden";
                input.name = key;
                input.value = campos[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
            alert("El producto se ha agregado al carrito.");
        }
        
    </script>
</head>
<body>
    
    <header>
        
        <h1>Joyeria El Orfebre</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li> 
                <li><a href="carrito.php"><i class="fas fa-shopping-cart"></i> </a></li>
                <li><a href="historial_compras.php">Compras</a></li>  
                <li><a href='perfil.php'><i class='fas fa-user-cog'></i> Perfil</a></li>
                
            </ul>
        </nav>
    </header>


    <?php
session_start();

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'tienda';
$username = 'root';
$password = '';

// Establecer conexión a la base de datos
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión a la base de datos: " . $e->getMessage();
    exit();
}

// Obtener categoría seleccionada
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// Formulario de filtro
echo '
<div style="text-align:center; margin: 30px 0;">
    <form method="get">
        <label for="categoria">Filtrar por categoría: </label>
        <select name="categoria" id="categoria" onchange="this.form.submit()">
            <option value="">Todas</option>
            <option value="anillos" '.($categoria=='anillos'?'selected':'').'>Anillos</option>
            <option value="aretes" '.($categoria=='aretes'?'selected':'').'>Aretes</option>
            <option value="cadenas" '.($categoria=='cadenas'?'selected':'').'>Cadenas</option>
            <option value="pulseras" '.($categoria=='pulseras'?'selected':'').'>Pulseras</option>
        </select>
    </form>
</div>';

// Consulta para obtener los productos desde la base de datos
if ($categoria) {
    $query = "SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE activo = 1 AND categoria = :categoria";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':categoria', $categoria);
    $stmt->execute();
} else {
    $query = "SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE activo = 1";
    $stmt = $conn->query($query);
}

echo "<div style='width: 400px; margin: 0 auto;'>";
echo "<div class='productos-contenedor'>";

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<div class='producto'>";
    echo "<h3>{$row['nombre']}</h3>";
    echo "<img src='imagenes/{$row['imagen']}' alt='Imagen del producto'>";
    echo "<p>Precio: {$row['precio']}</p>";
    echo "<p>Descripcion: {$row['descripcion']}</p>";

    // Agregar el formulario para agregar al carrito
    echo "<button type='button' onclick=\"agregarAlCarrito({$row['id']}, {$row['precio']}, '{$row['nombre']}', '{$row['imagen']}')\">Agregar al carrito</button>";

    echo "</div>";
}
echo "</div>";
echo "</div>";
?>
    
</body>
</html>