<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azzienda</title>

    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">

    <!-- Tipografía igual que login -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inria+Sans:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="main-container">

    <!-- NAVBAR -->
    <header class="navbar-container">
        <div class="logo-container">
            <img src="{{ asset('images/logo_azzienda.png') }}" alt="Logo Azzienda">
            <span class="logo-text">Azzienda</span>
        </div>

        <nav class="nav-container">
            <a href="{{ asset('contacto') }}">Contacto</a>
        <div class="header-btn-container">
            <a href="{{ asset('login') }}" class="btn-primary">Iniciar Sesión</a>
            <a href="{{ asset('registro') }}" class="btn-secondary">Registrarse</a>
        </div>
        </nav>


    </header>


    <!-- HERO -->
    <section class="hero-container" 
        style="background-image: url('{{ asset('images/hero-image.jpg') }}');">
        
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Convierte tus ideas en negocios reales</h1>
                <p>Simula, decide y crece sin arriesgar dinero.</p>
            </div>
        </div>
    </section>


    <!-- ABOUT -->
    <section class="about-container">
        <div class="about-content">
            <h2>¿Quiénes somos?</h2>
            <p>
                Azzienda es un simulador que te enseña a tomar decisiones reales.
                Analiza costos, ajusta precios y descubre la rentabilidad de tu próximo proyecto.
            </p>

            <div class="about-actions">
                <a href="{{ asset('login') }}" class="btn-primary">Iniciar Sesión</a>
                <a href="{{ asset('registro') }}" class="btn-secondary">Registrarse</a>
            </div>
        </div>
    </section>


    <!-- FEATURES -->
    <section class="features-container">
        <div class="features-content">

            <h3>Todo lo que necesitas para entender tu negocio</h3>

            <div class="features-grid">

                <div class="feature-item">
                    <p>Proyecta tus ganancias y visualiza el retorno antes del primer gasto.</p>
                </div>

                <div class="feature-item">
                    <p>Entiende cómo cada decisión afecta el destino de tu empresa.</p>
                </div>

                <div class="feature-item">
                    <p>Mejora tu estrategia con datos reales, no con suposiciones.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer-container">

        <div class="footer-section">
            <h4>Azzienda</h4>
            <a href="{{ asset('terminos') }}">Términos y condiciones</a>
            <a href="{{ asset('preguntas-frecuentes') }}">Preguntas frecuentes</a>
        </div>

        <div class="footer-section">
            <h4>Contacto</h4>
            <p>soporte@azzienda.com</p>
        </div>

        <div class="footer-section">
            <p>2026 ©</p>
        </div>

    </footer>

</div>

</body>
</html>