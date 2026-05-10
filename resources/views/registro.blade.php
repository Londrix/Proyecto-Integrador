<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>
<link rel="stylesheet" href="{{ asset('css/registro.css') }}">
<script src="{{ asset('js/registro.js') }}"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div id="mensaje" class="toast"></div>

<div class="container">

  <div class="header">
    <h2>Azzienda</h2>
  </div>

  <div class="top-btn">Regístrate</div>

  <div class="card">

    <form method="POST" action="{{ route('validar-registro') }}">
    @csrf

    <div class="grid">

        <!-- NOMBRE -->
        <div class="field">
            <label>Nombre</label>
            <div class="input-box">
                <i class="fa fa-user"></i>
                <input type="text" name="name" required>
            </div>
        </div>

        <!-- CORREO -->
        <div class="field">
            <label>Correo Electrónico</label>
            <div class="input-box">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email"  autocomplete="disable" required>
            </div>
        </div>

        <!-- PASSWORD -->
        <div class="field">
            <label>Contraseña</label>
            <div class="input-box">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" id="password" required>
                <i class="fa fa-eye toggle" onclick="togglePass('password', this)"></i>
            </div>
        </div>

        <!-- CONFIRM -->
        <div class="field">
            <label>Confirmar Contraseña</label>
            <div class="input-box">
                <i class="fa fa-lock"></i>
                <input type="password" name="password_confirmation" id="confirm" required>
                <i class="fa fa-eye toggle" onclick="togglePass('confirm', this)"></i>
            </div>
        </div>

    </div>

    <p class="note">* Campos obligatorios</p>

    <button type="submit" class="btn">Crear cuenta</button>

    <p class="terms">
        Al registrarte, aceptas los 
        <a href="{{ asset('terminos') }}">Términos y Condiciones</a>
    </p>

    <p class="login">
        ¿Ya tienes una cuenta? 
        <a href="{{ asset('login') }}">Inicia sesión</a>
    </p>

</form>

  </div>

</div>


</body>
</html>