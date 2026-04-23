<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Azzienda - Empresa</title>
<link rel="stylesheet" href="{{ asset('css/empresa.css') }}">
<script src="{{ asset('js/empresa.js') }}"></script>
</head>

<body>

<div id="mensaje" class="toast">✔ Guardado</div>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h2 class="logo">Azzenda</h2>

    <div class="menu">
      <a href="{{ asset('dashboard') }}"><p>🏠 Inicio</p></a>
      <a href="{{ asset('empresas') }}"><p>🏢 Empresas</p></a>
    </div>

    <div class="user">
      <a href="{{ asset('Perfil') }}">👤</a></div>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <button class="btn-save" onclick="guardarEmpresa()">
      Guardar progreso
    </button>

    <!-- CARD CENTRADA -->
    <div class="card">

      <!-- HEADER -->
      <div class="header-box">
        <h3>¿Cuál será el nombre de tu empresa?</h3>
      </div>

      <!-- FORM -->
      <div class="form">

        <div class="field">
          <label>Escribe aquí el nombre de la empresa</label>
          <input type="text" id="empresa">
        </div>

        <div class="field">
          <label>¿Que Giro tendrá tu empresa?</label>
          <input type="text" id="giro">
        </div>

      </div>

      <!-- BOTONES -->
      <div class="actions">
        <a href="{{ asset('dashboard') }}" class="btn">⬅ Anterior</a>
        <a href="{{ asset('oferta') }}" class="btn">Siguiente ➡</a>
      </div>

    </div>

  </main>

</div>


</body>
</html>