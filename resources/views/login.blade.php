<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inria+Sans:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>
    <div class = "main-container">
        <div class="logo-container">
            <img src="{{ asset('images/logo_azzienda.png') }}" alt="Logo">
            <h2>Azzienda</h2>
        </div>

        <div class="welcome">
            <h3>¡Bienvenido al simulador de negocios!</h3>
        </div>

        <div class="login-container">

            <div class="form-title">
                <h4>Ingresa tus datos para iniciar sesión</h4>
            </div>

            <form method="GET" action="{{ asset('dashboard') }}" class="login-form" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <label for="user">Usuario o correo electrónico</label>
                <input type="text" id="user" name="user" autocomplete="username" required>

                <label>Contraseña</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" required>

                    <!-- Icono mostrar -->
                    <img src="{{ asset('icons/eye-solid-full.svg') }}" 
                        id="eyeOpen" 
                        class="toggle-password"
                        alt="Mostrar contraseña"
                        tabindex="0">

                    <!-- Icono ocultar -->
                    <img src="{{ asset('icons/eye-slash-solid-full.svg') }}" 
                        id="eyeClose" 
                        class="toggle-password" 
                        alt="Ocultar contraseña"
                        tabindex="0"
                        style="display: none;">
                </div>

                <a href="{{ asset('forgot-password') }}">¿Olvidaste tu contraseña?</a>

                <p>
                    ¿No tienes cuenta?
                    <a href="{{ asset('registro') }}">Crea una</a>
                </p>

                <button type="submit">Iniciar sesión</button>

                <?php if (!empty($error)): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
            </form>
        </div>
    </div>

<script>
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClose = document.getElementById('eyeClose');

    function togglePassword() {
        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        // Alternar iconos
        eyeOpen.style.display = isHidden ? 'none' : 'block';
        eyeClose.style.display = isHidden ? 'block' : 'none';
    }

    function handleKey(e) {
        if (e.key === "Enter" || e.key === " ") {
            togglePassword();
        }
    }

    // Eventos

    eyeOpen.addEventListener('click', togglePassword);
    eyeClose.addEventListener('click', togglePassword);

    eyeOpen.addEventListener('keydown', handleKey);
    eyeClose.addEventListener('keydown', handleKey);
</script>
</body>
</html>