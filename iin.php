<!DOCTYPE html>
<html lang="es">
<cabeza>
    <meta charset="UTF-8">
    <meta name="viewport" content="ancho=ancho-del-dispositivo, escala-inicial=1.0">
    <title>Joyería Elegante - Joyería Fina</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="hoja de estilo">
    <link rel="hoja de estilo" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconectar" href="https://fonts.googleapis.com">
    <link rel="preconexión" href="https://fonts.gstatic.com" origen cruzado>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="hoja de estilo">
    <style id="estilo-de-aplicación">
        cuerpo {
            familia de fuentes: 'Poppins', sans-serif;
            color de fondo: #f8f5f2;
            color: #333;
        }
        h1, h2, h3, h4, h5 {
            familia de fuentes: 'Playfair Display', serif;
        }
        .logotipo {
            familia de fuentes: 'Playfair Display', serif;
            peso de la fuente: 700;
        }
        .barra de navegación {
            color de fondo: rgba(255, 255, 255, 0.95);
            caja-sombra: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .btn-oro {
            color de fondo: #d4af37;
            color: blanco;
            transición: todos los 0,3 s de facilidad;
        }
        .btn-gold:hover {
            color de fondo: #c4a030;
            transformar: translateY(-2px);
        }
        .tarjeta {
            transición: transformación 0,3 s facilidad, cuadro-sombra 0,3 s facilidad;
        }
        .tarjeta:hover {
            transformar: translateY(-5px);
            caja-sombra: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .campo de entrada {
            borde: 1px sólido #e2e8f0;
            radio del borde: 0,375rem;
            transición: color de borde 0,15 s entrada-salida suave, sombra de cuadro 0,15 s entrada-salida suave;
        }
        .campo de entrada:enfoque {
            color del borde: #d4af37;
            caja-sombra: 0 0 0 3px rgba(212, 175, 55, 0.25);
        }
        .categoría-btn {
            borde inferior: 2px sólido transparente;
            transición: todos los 0,3 s de facilidad;
        }
        .categoría-btn.activo {
            borde inferior: 2px sólido #d4af37;
            color: #d4af37;
        }
        .categoría-btn:hover {
            color: #d4af37;
        }
        .cargador {
            borde: 3px sólido #f3f3f3;
            borde superior: 3px sólido #d4af37;
            radio del borde: 50%;
            ancho: 30px;
            altura: 30px;
            animación: giro 1s lineal infinito;
            margen: 0 auto;
        }
        @keyframes girar {
            0% { transformar: rotar(0deg); }
            100% { transformar: rotar(360 grados); }
        }
        .sección-de-héroe {
            fondo: gradiente lineal(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://cdn.pixabay.com/photo/2021/11/06/16/50/jewellery-6773434_1280.jpg');
            tamaño de fondo: portada;
            posición de fondo: centro;
        }
        .page-enter {
            opacidad: 0;
        }
        .page-enter-active {
            opacidad: 1;
            transición: opacidad 300ms;
        }
        .page-exit {
            opacidad: 1;
        }
        .página-salida-activa {
            opacidad: 0;
            transición: opacidad 300ms;
        }
    </estilo>
</cabeza>
<cuerpo>
    <!-- Barra de navegación -->
    <nav class="navbar fixed w-full z-10 px-4 py-3">
        <div class="container mx-auto flex justify-between items-center">
            <div class="logotipo texto-2xl texto-oro">
                <a href="javascript:void(0)" class="text-gray-800">Elegancia<span class="text-gold font-bold" style="color: #d4af37;">Joyas</span></a>
            </div>
            <div class="hidden md:flex space-x-6">
                Inicio
                <a href="javascript:void(0)" class="hover:text-gold transition" id="nav-catalog">Catálogo</a>
                <a href="javascript:void(0)" class="hover:text-gold transition">Nosotros</a>
                <a href="javascript:void(0)" class="hover:text-gold transition">Contacto</a>
            </div>
            <div class="flex items-center space-x-4">
                <a href="javascript:void(0)" id="usuario-btn" clase="oculto">
                    <i class="fas fa-user text-gray-700"></i>
                </a>
                <a href="javascript:void(0)" id="loginBtn" class="btn-gold px-4 py-2 rounded hover:shadow-lg">
                    Iniciar sesión
                </a>
                <div id="Información del usuario" clase="oculto">
                    <span id="nombreusuario" clase="mr-2"></span>
                    Cerrar sesión
                </div>
                <button class="md:hidden" id="mobile-menu-btn">
                    <i class="fas fa-bars text-gray-700 text-xl"></i>
                </botón>
            </div>
        </div>
    </nav>
    <!-- Menú móvil -->
    <div id="menú-móvil" clase="zoom fijo z-20 con fondo completo, blanco, sombra, lg, py-4 px-6 oculto" estilo="arriba: 70px;">
        <div class="flex flex-col espacio-y-4">
            Inicio
            <a href="javascript:void(0)" class="py-2 hover:text-gold transition">Catálogo</a>
            <a href="javascript:void(0)" class="py-2 hover:text-gold transition">Nosotros</a>
            <a href="javascript:void(0)" class="py-2 hover:text-gold transition">Contacto</a>
        </div>
    </div>
    <!-- Contenido principal -->
    <div id="app" class="pt-16">
        <!-- Iniciar sesión/Registrarse Ver -->
        <div id="auth-view" class="min-h-screen flex items-center justify-center px-4">
            <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
                <div class="mb-6 text-center">
                    Bienvenido
                    <p class="text-gray-600">Ingresa a tu cuenta o regístrate</p>
                </div>
                
                <div class="flex mb-6">
                    Iniciar sesión
                    Registrarse
                </div>
                
                <!-- Formulario de inicio de sesión -->
                <form id="formulario-de-inicio-de-sesión" clase="espacio-y-4">
                    <div>
                        <label for="login-email" class="block text-gray-700 mb-1">Correo Electrónico</label>
                        <input id="correo-de-inicio-de-sesión" tipo="correo-de-inicio" clase="campo-de-entrada w-completo px-4 py-2 foco:outline-none" marcador-de-posición="tucorreo@ejemplo.com" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error de correo electrónico de inicio de sesión"></p>
                    </div>
                    
                    <div>
                        Contraseña
                        <input id="contraseña-de-inicio-de-sesión" tipo="contraseña" clase="campo-de-entrada w-completo px-4 py-2 foco:esquema-ninguno" marcador de posición="••••••••" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-de-contraseña-de-inicio-de-sesión"></p>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="recuérdame" type="checkbox" class="h-4 w-4 text-gold focus:ring-gold border-gray-300 rounded">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-700">Grabarme</label>
                        </div>
                        <a href="javascript:void(0)" class="text-sm text-gold hover:underline">¿Olvidaste tu contraseña?</a>
                    </div>
                    
                    Iniciar sesión
                </form>
                
                <!-- Formulario de registro -->
                <form id="register-form" class="space-y-4 hidden">
                    <div>
                        <label for="register-name" class="block text-gray-700 mb-1">Nombre completo</label>
                        <input id="nombre-de-registro" tipo="texto" clase="campo-de-entrada w-completo px-4 py-2 foco:outline-none" marcador-de-posición="Tu nombre" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-de-nombre-de-registro"></p>
                    </div>
                    
                    <div>
                        <label for="register-email" class="block text-gray-700 mb-1">Correo Electrónico</label>
                        <input id="correo-de-registro" tipo="correo-de-registro" clase="campo-de-entrada w-completo px-4 py-2 foco:outline-none" marcador-de-posición="tucorreo@ejemplo.com" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error de registro de correo electrónico"></p>
                    </div>
                    
                    <div>
                        Contraseña
                        <input id="contraseña-de-registro" tipo="contraseña" clase="campo-de-entrada w-completo px-4 py-2 foco:esquema-ninguno" marcador de posición="••••••••" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-de-registro-de-contraseña"></p>
                    </div>
                    
                    <div>
                        <label for="register-confirm-password" class="block text-gray-700 mb-1">Confirmar contraseña</label>
                        <input id="registrar-confirmar-contraseña" tipo="contraseña" clase="campo-de-entrada w-completo px-4 py-2 foco:esquema-ninguno" marcador de posición="••••••••" requerido>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error de registro y confirmación de contraseña"></p>
                    </div>
                    
                    <div class="flex items-center">
                        <input id="terms" type="checkbox" class="h-4 w-4 text-gold focus:ring-gold border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-700">Acepto los <a href="javascript:void(0)" class="text-gold hover:underline">términos y condiciones</a></label>
                    </div>
                    
                    Registrarse
                </form>
            </div>
        </div>
        <!-- Vista de catálogo -->
        <div id="vista-del-catálogo" class="min-h-screen oculto">
            <!-- Sección de héroe -->
            <div class="sección-de-héroe texto-blanco centro-de-texto py-20">
                <div class="container mx-auto px-4">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">Joyas que cuentan historias</h1>
                    <p class="text-xl mb-8 max-w-2xl mx-auto">Descubre nuestra colección exclusiva de joyería fina, hecha para realzar tu belleza natural.</p>
                    Ver colección
                </div>
            </div>
            
            <!-- Categorías -->
            <div class="bg-white py-6 shadow-sm sticky top-16 z-5">
                <div class="contenedor mx-auto">
                    <div class="flex justify-center space-x-1 md:space-x-8 overflow-x-auto px-4">
                        Todos los días
                        <button class="category-btn px-3 py-2 whitespace-nowrap text-sm md:text-base font-medium" data-category="anillos">Anillos</button>
                        <button class="category-btn px-3 py-2 whitespace-nowrap text-sm md:text-base font-medium" data-category="collares">Collares</button>
                        <button class="category-btn px-3 py-2 whitespace-nowrap text-sm md:text-base font-medium" data-category="pulseras">Pulseras</button>
                        <button class="category-btn px-3 py-2 whitespace-nowrap text-sm md:text-base font-medium" data-category="pendientes">Pendientes</button>
                    </div>
                </div>
            </div>
            
            <!-- Indicador de carga -->
            <div id="cargando" clase="py-20 oculto">
                <div class="cargador"></div>
                <p class="text-center mt-4 text-gray-600">Cargando productos...</p>
            </div>
            
            <!-- Cuadrícula de productos -->
            <div class="container mx-auto px-4 py-12">
                <div id="productos-cuadrícula" clase="cuadrícula cuadrícula-columnas-1 md:cuadrícula-columnas-2 lg:cuadrícula-columnas-3 xl:cuadrícula-columnas-4 espacio-8">
                    <!-- Los productos se cargarán aquí -->
                </div>
                
                <!-- Estado vacío -->
                <div id="estado-vacío" clase="centro-de-texto py-16 oculto">
                    <i class="fas fa-search text-4xl text-gray-400mb-4"></i>
                    <h3 class="text-xl font-medium">No se encontraron productos</h3>
                    <p class="text-gray-600 mt-2">Intenta con otra categoría o vuelve más tarde.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal del producto -->
    <div id="product-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-blanco redondeado-lg sombra-xl máx. ancho-4xl ancho completo máx. alto-90vh desbordamiento-y-automático">
            <div class="flex justify-end p-4">
                <button id="close-modal" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-times text-xl"></i>
                </botón>
            </div>
            <div class="cuadrícula cuadrícula-columnas-1 md:cuadrícula-columnas-2 espacio-8 pág.-6">
                <div class="flex items-center justify-center">
                    <img id="modal-image" src="" alt="Producto" class="max-w-full h-auto max-h-80 object-cover">
                </div>
                <div>
                    <h2 id="título-modal" clase="texto-2xl fuente-negrita mb-2"></h2>
                    <p id="categoría-modal" clase="texto-oro mb-4"></p>
                    <div class="flex items-center mb-4">
                        <div class="texto-amarillo-400 flex">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="ml-2 text-gray-600">(24 reseñas)</span>
                    </div>
                    <p id="modal-price" class="text-2xl font-bold mb-4"></p>
                    <p id="modal-description" class="text-gray-600mb-6"></p>
                    Añadir al carrito
                </div>
            </div>
        </div>
    </div>
    <script id="script de la aplicación">
        // Datos de productos simulados
        productos constantes = [
            {
                identificación: 1,
                nombre: "Anillo de Diamantes Celestial",
                descripción: "Anillo de oro blanco de 18k con diamantes incrustados en un patrón celestial único.",
                shortDescription: "Elegante anillo de oro blanco con diamantes",
                precio: 1250.00,
                categoría: "anillos",
                Imagen: "https://cdn.pixabay.com/photo/2015/03/26/09/41/ring-690856_1280.jpg"
            },
            {
                identificación: 2,
                nombre: "Collar de Perlas Royale",
                descripción: "Collar de perlas cultivadas con cierre de oro de 14k, perfecto para ocasiones formales.",
                shortDescription: "Collar de perlas cultivadas con cierre de oro",
                precio: 890.00,
                categoría: "collares",
                Imagen: "https://cdn.pixabay.com/photo/2019/08/08/05/25/pearl-necklace-4391743_1280.jpg"
            },
            {
                identificación: 3,
                nombre: "
                nombre: "
                Pulsera de Oro",
                descripción: "Pulsera de oro de 18k con estrellas en la parte superior.",
                shortDescription: "Pulsera de oro con estrellas",
                precio: 250.00,
                categoría: "pulseras",
                Imagen: "https://cdn.pixabay.com/photo/2019/08/08/05/25/pearl-necklace-4391743_1280.jpg"
            },
            {
                identificación: 4,
                nombre: "Pendiente de Oro",
                descripción: "Pendiente de oro de 18k con un diamante en la parte superior.",
                shortDescription: "Pendiente de oro con diamante",
                precio: 350.00,
                categoría: "pendientes",
                Imagen: "https://cdn.pixabay.com/photo/2019/08/08/05/25/pearl-necklace-4391743_1280.jpg"
            }
        ];
        // 1. Inicializar productos en localStorage si no está presente
        si (!localStorage.getItem('productos')) {
            const productos iniciales = [
                { id:1, nombre:"Anillo de Diamantes Celestial", shortDescription:"Elegante anillo de oro blanco", precio:1250.00, categoría:"anillos", imagen:"…" },
                { id:2, nombre:"Collar de Perlas Royale", shortDescription:"Collar de perlas cultivadas", precio:890.00, categoría:"collares", imagen:"…" },
                { id:3, nombre:"Pulsera de Oro", shortDescription:"Pulsera de oro con estrellas", precio:250.00, categoría:"pulseras", imagen:"…" },
                { id:4, nombre:"Pendiente de Oro", shortDescription:"Pendiente de oro con diamante", precio:350.00, categoría:"pendientes", imagen:"…" }
            ];
            localStorage.setItem('productos', JSON.stringify(initialProducts));
        }
        deje que los productos = JSON.parse(localStorage.getItem('productos'));
        // 2. Ayudantes de gestión de sesiones
        función setSession(usuario) {
            localStorage.setItem('usuario', JSON.stringify(usuario));
            renderNav();
        }
        función clearSession() {
            localStorage.removeItem('usuario');
            renderNav();
        }
        función getSession() {
            devuelve JSON.parse(localStorage.getItem('usuario'));
        }
        // 3. Validación de formularios en tiempo real
        función validateField(entrada, regex, errorMsgId, mensaje) {
            entrada.addEventListener('entrada', () => {
                const errEl = document.getElementById(errorMsgId);
                si (!regex.test(entrada.valor)) {
                    errEl.textContent = mensaje;
                    errEl.classList.remove('oculto');
                } demás {
                    errEl.classList.add('oculto');
                }
            });
        }
        // En DOM listo…
        documento.addEventListener('DOMContentLoaded', () => {
            // a) Configurar reglas de validación
            validarCampo(
                document.getElementById('registrar-correo-electrónico'),
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                'error de registro de correo electrónico',
                'Correo inválido'
            );
            validarCampo(
                document.getElementById('contraseña de registro'),
                /^(?=.{6,}).*$/,
                'error de registro de contraseña',
                Mínimo 6 caracteres
            );
            validarCampo(
                document.getElementById('registrar-confirmar-contraseña'),
                // confirmar igual a contraseña
                nueva expresión regular (`^${document.getElementById('register-password').value}$`),
                'error de registro-confirmación-contraseña',
                'Las contraseñas no coinciden'
            );
            //… lo mismo para los campos de inicio de sesión…
            // b) Controlador de registro
            document.getElementById('register-form').addEventListener('submit', e => {
                e.preventDefault();
                const nombre = document.getElementById('nombre-de-registro').value.trim();
                const email = document.getElementById('registrar-correo-electrónico').value.trim();
                const pwd = document.getElementById('contraseña de registro').value;
                // almacén de usuarios simple
                dejar que los usuarios = JSON.parse(localStorage.getItem('usuarios')||'[]');
                si (usuarios.find(u=>u.email===email)) {
                    alert('El correo ya está registrado');
                    devolver;
                }
                usuarios.push({ nombre, correo electrónico, contraseña });
                localStorage.setItem('usuarios', JSON.stringify(usuarios));
                setSession({ nombre, correo electrónico });
                alert('Registro exitoso');
            });
            // c) Controlador de inicio de sesión
            document.getElementById('login-form').addEventListener('submit', e => {
                e.preventDefault();
                const email = document.getElementById('login-email').value.trim();
                const pwd = document.getElementById('contraseña-de-inicio-de-sesión').value;
                dejar que los usuarios = JSON.parse(localStorage.getItem('usuarios')||'[]');
                const usuario = usuarios.find(u=>u.email===email && u.pwd===pwd);
                si (!usuario) {
                    alert('Credenciales incorrectas');
                    devolver;
                }
                setSession(usuario);
            });
            documento.getElementById('logoutBtn').addEventListener('click', clearSession);
            // d) Representar la navegación en función de la sesión
            función renderNav() {
                constante usuario = getSession();
                document.getElementById('loginBtn').classList.toggle('oculto', !!usuario);
                document.getElementById('userInfo').classList.toggle('oculto', !usuario);
                si (usuario) {
                    document.getElementById('userName').textContent = usuario.nombre;
                }
            }
            renderNav();
            // e) Render inicial del producto
            const grid = document.getElementById('productos-grid');
            const cargando = document.getElementById('cargando');
            const empty = document.getElementById('estado-vacío');
            función renderProducts(lista) {
                cuadrícula.innerHTML = '';
                si (!lista.longitud) {
                    vacío.classList.remove('oculto');
                    devolver;
                }
                vacío.classList.add('oculto');
                lista.paraCada(p => {
                    const tarjeta = document.createElement('div');
                    card.className = 'tarjeta fondo-blanco redondeado-lg desbordamiento-sombra oculta';
                    tarjeta.innerHTML = `
                        <img src="${p.image}" alt="${p.name}" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="font-bold">${p.nombre}</h3>
                            <p class="text-gray-600">${p.shortDescription}</p>
                            <p class="mt-2 font-semibold">${p.price.toFixed(2)} €</p>
                        </div>`;
                    cuadrícula.appendChild(tarjeta);
                });
            }
            renderProducts(productos);
            // 4. Filtrado de categorías
            documento.querySelectorAll('.category-btn').forEach(btn => {
                btn.addEventListener('clic', () => {
                    documento.querySelectorAll('.category-btn').forEach(b=>b.classList.remove('active'));
                    btn.classList.add('activo');
                    constante cat = btn.dataset.categoría;
                    cargando.classList.remove('oculto');
                    establecerTiempo de espera(() => {
                        const filtrado = cat === 'todos'
                            ? productos
                            : productos.filtro(p=>p.categoría===cat);
                        renderProducts(filtrado);
                        cargando.classList.add('oculto');
                    }, 500); // simular carga
                });
            });
        });
    </script>
</cuerpo>
</html>
