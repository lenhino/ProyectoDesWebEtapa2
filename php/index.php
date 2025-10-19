<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SolucionesIT | Tecnología para tu Negocio</title>
    <link rel="stylesheet" href="style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="header__container">
            <a href="#inicio" class="header__logo">SolucionesIT</a>
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li><a href="#inicio" class="header__nav-link">Inicio</a></li>
                    <li><a href="#servicios" class="header__nav-link">Servicios</a></li>
                    <li><a href="#portafolio" class="header__nav-link">Portafolio</a></li>
                    <li><a href="#contacto" class="header__nav-link">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="inicio" class="hero">
        <div class="hero__container">
            <h1 class="hero__title">Tecnología al servicio de tu negocio</h1>
            <p class="hero__subtitle">Soluciones simples y efectivas para emprendedores</p>
            <a href="#contacto" class="hero__button">Contáctanos</a>
        </div>
    </section>

    <section id="servicios" class="services">
        <div class="services__container">
            <h2 class="services__title">Nuestros Servicios</h2>
            <div class="services__grid">
                <article class="service-card">
                    <h3 class="service-card__title">Desarrollo Web</h3>
                    <p class="service-card__text">Páginas web responsivas y modernas, adaptadas a tus necesidades.</p>
                </article>
                <article class="service-card">
                    <h3 class="service-card__title">Soporte Técnico</h3>
                    <p class="service-card__text">Asistencia remota y mantenimiento de equipos.</p>
                </article>
                <article class="service-card">
                    <h3 class="service-card__title">Asesoría IT</h3>
                    <p class="service-card__text">Recomendaciones personalizadas para optimizar tu tecnología.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="portafolio" class="portfolio">
        <div class="portfolio__container">
            <h2 class="portfolio__title">Nuestro Trabajo</h2>
            <div class="portfolio__grid">
                <div class="portfolio__item">
                    <img src="https://via.placeholder.com/300x200" alt="Proyecto 1" class="portfolio__img">
                    <p class="portfolio__description">Página web para restaurante local</p>
                </div>
                <div class="portfolio__item">
                    <img src="https://via.placeholder.com/300x200" alt="Proyecto 2" class="portfolio__img">
                    <p class="portfolio__description">Sistema de inventario para tienda</p>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <p>Haz click para cargar detalles de un proyecto simulado (Web Restaurante):</p>
                <button id="load-details-btn" class="hero__button" style="margin-top: 10px;">Cargar Detalles del Proyecto</button>
            </div>
            
            <div id="portfolio-details-container" style="margin-top: 2rem; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; background: #fff; text-align: left;">
                <p>Aquí se mostrarán los detalles del proyecto cargados con FETCH al hacer click en el botón superior.</p>
            </div>
        </div>
    </section>

    <!-- Sección de contacto con mensajes integrados -->
    <section id="contacto" class="contact">
        <div class="contact__container">
            <h2 class="contact__title">Contáctanos</h2>

            <?php
            // Mostrar mensajes de sesión (si existen)
            if (isset($_SESSION['mensaje_exito'])) {
                echo '<p class="contact__success">'.htmlspecialchars($_SESSION['mensaje_exito']).'</p>';
                unset($_SESSION['mensaje_exito']);
            }
            if (isset($_SESSION['mensaje_error'])) {
                echo '<p class="contact__error">'.htmlspecialchars($_SESSION['mensaje_error']).'</p>';
                unset($_SESSION['mensaje_error']);
            }
            ?>

            <form class="contact__form" action="php/insert.php" method="POST">
                <?php 
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                ?>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre" required class="contact__input">

                <label for="email">Correo:</label>
                <input type="email" id="email" name="email" placeholder="ejemplo@email.com" required class="contact__input">

                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje" placeholder="Escribe tu mensaje aquí" required class="contact__textarea"></textarea>

                <button type="submit" class="contact__button">Enviar</button>
            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="footer__container">
            <p class="footer__text">© 2025 SolucionesIT. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
