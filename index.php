<!DOCTYPE html>
<html>
<head>
    <title>Joyeria El Orfebre </title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="js/script.js"></script>
    <link rel="stylesheet" type="text/css" href="css/estilos.css">
    
        
</head>
<body>
    <header>
        <img src="imagenes/P1.png" alt="Logo" class="logo" style="width: 50px; height: 50px;">
        <h1>Joyeria El Orfebre</h1>
    
    
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li> 
            <li><a href="productos.php">Productos</a></li>                
            <li><a href="carrito.php"><i class="fas fa-shopping-cart"></i> </a></li>
            <li><a href="historial_compras.php">Compras</a></li>
            <?php
            session_start();
            if (isset($_SESSION['cliente_id'])) {
                echo "<li><a href='logout.php'>Cerrar</a></li>";
            } else {
                echo "<li><a href='login.php'><i class='fas fa-sign-in-alt'></i> Iniciar</a></li>";
            }
            ?>
            <li><a href='perfil.php'><i class='fas fa-user-cog'></i> Perfil</a></li>
        </ul>
    </nav>
</header>


    <div class="contenido">
        <?php
        if (isset($_SESSION['cliente_id'])) {
            echo "<span><h2>Bienvenido, Cliente</h2></span>";
        } else {
            echo "<span><h2>Bienvenido a nuestra tienda en línea</h2></span>";
        }
        ?>
       <section id="banner">
    <div class="banner-slide">
        <img src="imagenes/diamantes 2.jpg" alt="Banner 1" class="active">
        <div class="banner-text">
            <h2>Bienvenido a nuestra tienda en línea</h2>
            <p>Descubre nuestra selección de productos de alta calidad</p>
       </div>
    </div>

</section>


        <section id="destacados">
            

            <div class="producto destacado">
                <img src="imagenes/P1.png" alt="Producto 1">
                <h3> Anillos</h3>
                <a href="productos.php?categoria=anillos">
                    <button type="button">Ver Productos</button>
                </a>
            </div>

            <div class="producto destacado">
                <img src="imagenes/CADENA-SERPIENTE.jpg" alt="Producto 2">
                <h3>Cadenas</h3>
                <a href="productos.php?categoria=cadenas">
                    <button type="button">Ver Productos</button>
                </a>
            </div>

            <div class="producto destacado">
                <img src="imagenes/aretes.jpg" alt="Produc 3">
                <h3>Aretes</h3>
                <a href="productos.php?categoria=aretes">
                    <button type="button">Ver Productos</button>
                </a>
            </div>

        </section>

    <footer>
        <h4>VISIÓN</h4>
        <p>
        Ser reconocidos como la joyería líder en la región de puerto boyaca, destacándonos
        por la excelencia en calidad, innovación y diseño de nuestras piezas, así como por 
        el compromiso y confianza que brindamos a nuestros clientes. Aspiramos a expandir 
        nuestra presencia, manteniendo siempre la tradición y el arte de la joyería fina.
        </p>

        <h4>MISIÓN</h4>
        <p>
        Ofrecer a nuestros clientes joyas de alta calidad, elaboradas con materiales 
        selectos y un esmerado trabajo artesanal. Nos comprometemos a brindar un servicio
        personalizado, asesorando a cada cliente para que encuentre la pieza perfecta para
        cada ocasión, y a mantenernos a la vanguardia en tendencias y diseño, sin perder 
        la esencia y valores que nos distinguen.
        </p>
    </footer>

</p>
</footer>
    <div class="recuadro">
    <div style="display: flex; align-items: flex-start;">
        <img src="imagenes/joyeria-inter-tienda-el-tesoro-2.jpg" alt="Imagen informativa" style="width: 50%;">
        <p style="margin-left: 20px; font-size: 16px; line-height: 1.5;"> 
        Contamos con un local físico y más de # años de experiencia, dedicados a brindar 
        un excelente servicio y joyería de alta calidad para nuestros clientes. Nos enorgullece 
        ofrecer una amplia variedad de piezas únicas y exclusivas, elaboradas con materiales
        de primera y un cuidado artesanal en cada detalle. <br> Nuestro compromiso es acompañar a 
        nuestros clientes en los momentos más importantes de su vida, asesorándolos para que 
        encuentren la joya perfecta para cada ocasión. Además, trabajamos constantemente en 
        innovar nuestros diseños y mantenernos a la vanguardia de las tendencias, sin perder 
        la esencia y tradición que nos caracteriza. <br> En Joyeria El Orfebre, la satisfacción 
        y confianza de nuestros clientes es nuestra mayor recompensa.
        </p>
    </div>
</div>
<footer>

<p>Este es nuestro  <a href="contacto.php">Contacto</a> Todos los derechos reservados &copy; 2023.</p>
</footer>
</body>
</html>


