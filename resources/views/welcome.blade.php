<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azzienda</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            <span class="logo-text">Azzienda: de idea a empresa</span>
        </div>

        <div class="nav-buttons">
            <p>
                <!--Esta parte se quedara asi por mientras, pero se planea que el boton 
                de iniciar sesion redirija a la pagina de login y el de registrarse a la pagina de registro-->
                Iniciar Sesión
                Registrarse
            </p>
        </div>
    </header>


    <!-- HERO -->
    <section class="hero">
        <div class="overlay">
            <div class="hero-text">
                <h2>“Convierte tus ideas en negocios reales”</h2>
                <p>Simula, decide y crece sin arriesgar dinero.</p>
            </div>
        </div>
    </section>


    <!-- QUIENES SOMOS -->
    <section class="about">
        <h2>¿Quiénes somos?</h2>
        <p>
            “Azzienda es un simulador que te enseña a tomar decisiones reales.”
            Analiza costos, ajusta precios y descubre la rentabilidad de tu próximo gran proyecto.
        </p>

       <!--Aqui se pondra luego la parte de botones que lleven al login y al registro pero se agregaran luego, por ahora se quedara asi-->
        <div class="about-buttons">
            <p>
                Iniciar Sesión
                Registrarse
            </p>
        </div>
    </section>


    <!-- FEATURES -->
    <section class="features">
        <div class="features-box">
            <h3>“Todo lo que necesitas para entender tu negocio”</h3>

            <ul>
                <li>Proyecta tus ganancias: Visualiza el retorno de inversión antes del primer gasto.</li>
                <li>Domina tus decisiones: Entiende cómo cada elección cambia el destino de tu empresa.</li>
                <li>Aprende en tiempo real: Mejora tu estrategia con datos precisos, no con suposiciones.</li>
            </ul>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-left">
            <h4>Azzienda</h4>
            <p>Políticas y privacidad</p>
            <p>Términos y condiciones</p>
        </div>

        <div class="footer-center">
            <h4>Contacto</h4>
            <p>soporte@azzienda.com</p>
        </div>

        <div class="footer-right">
            <p>2026 ©</p>
        </div>
    </footer>

</body>
</html>