<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil</title>

<link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div id="toast"></div>

<div class="wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div>
      <h2 class="logo">Azzenda</h2>

      <div class="menu">
        <p class="active">🏠 Inicio</p>
        <p>🏢 Empresas</p>
      </div>
    </div>

    <div class="user">👤</div>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- TOP -->
    <div class="top">
      <h2>Azzenda</h2>
      <a href="{{ asset('/') }}" class="logout">Cerrar sesión</a>
    </div>

    <div class="card-container">

      <!-- HEADER -->
      <div class="header">
        <div>
          <h3>Mi perfil</h3>
          <span>Gestiona tu información personal y preferencias de cuenta</span>
        </div>

        <button class="edit">✏ Editar perfil</button>
      </div>

      <!-- PERFIL -->
      <div class="profile">
        <div class="avatar"></div>

        <div>
          <h4>Alondra Ramirez</h4>
          <p>alondra@gmail.com</p>
          <small>Miembro desde: 20/04/2026</small>
        </div>
      </div>

      <!-- INFO -->
      <div class="card">
        <h4>Información personal</h4>

        <div class="grid3">
          <input value="Alondra Guadalupe">
          <input value="Ramirez">
          <input value="Ramirez">
          <input value="21">
          <input value="alondra@gmail.com">
          <input value="8712131415">
        </div>
      </div>

      <!-- PREFERENCIAS -->
      <div class="card">
        <h4>Preferencias</h4>

        <div class="grid2">
          <select><option>Español</option></select>
          <select><option>MXN - Peso mexicano</option></select>
        </div>

        <div class="theme">
          <button class="active">☀ Claro</button>
          <button>🌙 Oscuro</button>
        </div>
      </div>

      <!-- SEGURIDAD -->
      <div class="card security">

        <h4>Seguridad</h4>

        <div class="security-grid">

          <div>
            <label>Contraseña</label>
            <input type="password" value="********">
            <small>Se recomienda usar una contraseña segura</small><br>

            <button class="change-pass">Cambiar contraseña</button>
          </div>

          <div class="delete-box">
            <h5>Eliminar cuenta</h5>
            <p>Elimina tu cuenta y todos los datos asociados permanentemente.</p>
            <button class="delete">Eliminar</button>
          </div>

        </div>

      </div>

    </div>

  </main>

</div>

<script src="perfil.js"></script>

</body>
</html>