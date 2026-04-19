<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - Azzenda</title>
<link rel="stylesheet" href="{{ asset('css/registro.css') }}">
<script src="{{ asset('js/registro.js') }}"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div id="mensaje" class="toast"></div>

<div class="container">

  <div class="header">
    <h2>Azzenda</h2>
  </div>

  <div class="top-btn">Regístrate</div>

  <div class="card">

    <form id="formulario">

      <div class="grid">

        <!-- IZQUIERDA -->
        <div class="field">
          <label>Nombre(s)</label>
          <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" id="nombre">
          </div>
        </div>

        <div class="field">
          <label>Correo Electrónico</label>
          <div class="input-box">
            <i class="fa fa-envelope"></i>
            <input type="email" id="correo">
          </div>
        </div>

        <div class="field">
          <label>Apellido Paterno</label>
          <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" id="apP">
          </div>
        </div>

        <div class="field">
          <label>Teléfono</label>
          <div class="input-box">
            <i class="fa fa-phone"></i>
            <input type="text" id="telefono">
          </div>
        </div>

        <div class="field">
          <label>Apellido Materno</label>
          <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" id="apM">
          </div>
        </div>

        <div class="field">
          <label>Contraseña</label>
          <div class="input-box">
            <i class="fa fa-lock"></i>
            <input type="password" id="password">
            <i class="fa fa-eye toggle" onclick="togglePass('password', this)"></i>
          </div>
        </div>

        <div class="field">
          <label>Edad</label>
          <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="number" id="edad">
          </div>
        </div>

        <div class="field">
          <label>Confirmar Contraseña</label>
          <div class="input-box">
            <i class="fa fa-lock"></i>
            <input type="password" id="confirm">
            <i class="fa fa-eye toggle" onclick="togglePass('confirm', this)"></i>
          </div>
        </div>

      </div>

      <p class="note">* Campos obligatorios</p>

      <button type="submit" class="btn">Crear cuenta</button>

      <p class="terms">
        Al registrarse, acepta los Términos y Condiciones
      </p>

      <p class="login">
        ¿Ya tienes una cuenta? 
        <span onclick="irLogin()">Inicia sesión</span>
      </p>

    </form>

  </div>

</div>


</body>
</html>