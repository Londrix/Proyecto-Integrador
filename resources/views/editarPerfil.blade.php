<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil</title>
<link rel="stylesheet" href="{{ asset('css/editarPerfil.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div>
      <h2 class="logo">Azzenda</h2>

      <nav class="menu">
        <p>🏠 Inicio</p>
        <p>🏢 Empresas</p>
      </nav>
    </div>

    <div class="user">👤</div>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <div class="card">

      <!-- HEADER -->
      <div class="header">
        <div>
          <h2>Mi perfil</h2>
          <span>Gestiona tu información personal y preferencias de cuenta</span>
        </div>

        <button class="btn-green">⬅ Volver a mi perfil</button>
      </div>

      <!-- PERFIL -->
      <div class="profile-box">
        <div class="avatar"></div>

        <div class="info">
          <h3>Alondra Ramirez</h3>
          <p>alondra@gmail.com</p>
          <small>Miembro desde: 20/04/2026</small>
        </div>
      </div>

      <!-- INFO -->
      <div class="section">
        <h4>Información personal</h4>

        <div class="grid-3">
          <div><label>Nombre(s)</label><input value="Alondra Guadalupe"></div>
          <div><label>Apellido Paterno</label><input value="Ramirez"></div>
          <div><label>Apellido Materno</label><input value="Ramirez"></div>

          <div><label>Edad</label><input value="21"></div>
          <div><label>Correo</label><input value="alondra@gmail.com"></div>
          <div><label>Teléfono</label><input value="8712131415"></div>
        </div>
      </div>

      <!-- PREFERENCIAS -->
      <div class="section">
        <h4>Preferencias</h4>

        <div class="grid-2">
          <div>
            <label>Idioma</label>
            <select><option>Español</option></select>
          </div>

          <div>
            <label>Moneda por defecto</label>
            <select><option>MXN - Peso mexicano</option></select>
          </div>
        </div>

        <div class="theme">
          <span>Tema de la aplicación</span>
          <button class="active">☀ Claro</button>
          <button>🌙 Oscuro</button>
        </div>
      </div>

      <!-- SEGURIDAD -->
      <div class="section">
        <h4>Seguridad</h4>

        <div class="grid-2">

          <div class="input-icon">
            <label>Contraseña actual</label>
            <input type="password">
            <i class="fa fa-eye"></i>
          </div>

          <div class="input-icon">
            <label>Nueva contraseña</label>
            <input type="password">
            <i class="fa fa-eye"></i>
          </div>

          <div class="input-icon full">
            <label>Confirmar contraseña</label>
            <input type="password">
            <i class="fa fa-eye"></i>
          </div>

        </div>
      </div>

      <!-- FOOTER -->
      <div class="footer">
        <span>⚠ Asegúrate de guardar tus cambios antes de salir.</span>

        <div>
          <button class="cancel">Cancelar</button>
          <button class="save">Guardar</button>
        </div>
      </div>

    </div>

  </main>

</div>
<script src="editarperfil.js"></script>
</body>
</body>
</html>