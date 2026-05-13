<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Perfil | Azzienda</title>

<link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div id="toast"></div>

<div class="wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div>
      <h2 class="logo">Azzienda</h2>

      <ul class="menu">
            <a href="{{ route('dashboard')}}"><i class="fa-solid fa-house"></i> 🏠 Inicio</a>
         
        </ul>

        <div class="sidebar-user">
            <a href="{{ route('perfil.show') }}">
                <i class="fa-solid fa-circle-user">Perfil</i>
            </a>
        </div>

  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- TOP -->
    <div class="top">
      <h2>Azzienda</h2>
      <a href="{{ route('logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
      </form>
    </div>

    <div class="card-container">

      <!-- HEADER -->
      <div class="header">
        <div>
          <h3>Mi perfil</h3>
          <span>Gestiona tu información personal y preferencias de cuenta</span>
        </div>
        
        @if(session('success'))
          <div style="color: green; padding: 10px; margin-bottom: 10px; background: #e8f5e9; border-radius: 8px;">
            {{ session('success') }}
          </div>
        @endif

        <a href="{{ route('perfil.edit') }}" class="edit">Editar Perfil</a>      
      </div>

      <!-- PERFIL -->
      <div class="profile">
        <div class="avatar"></div>

        <div>
          <h4>{{ auth()->user()->name }}</h4>
          <p>{{ auth()->user()->email }}</p>
          <small>Miembro desde: {{ auth()->user()->created_at->format('d/m/Y') }}</small>
        </div>
      </div>

      <!-- PREFERENCIAS -->
      <div class="card">
        <h4>Preferencias</h4>

        <div class="grid2">
          <select disabled>
            <option {{ auth()->user()->language ?? 'es' == 'es' ? 'selected' : '' }}>Español</option>
            <option {{ auth()->user()->language ?? '' == 'en' ? 'selected' : '' }}>Inglés</option>
          </select>
          <select disabled>
            <option {{ auth()->user()->currency ?? 'mxn' == 'mxn' ? 'selected' : '' }}>MXN - Peso mexicano</option>
            <option {{ auth()->user()->currency ?? '' == 'usd' ? 'selected' : '' }}>USD - Dólar americano</option>
          </select>
        </div>

        <div class="theme">
          <button class="{{ (auth()->user()->theme ?? 'light') == 'light' ? 'active' : '' }}" disabled>☀ Claro</button>
          <button class="{{ (auth()->user()->theme ?? '') == 'dark' ? 'active' : '' }}" disabled>🌙 Oscuro</button>
        </div>
      </div>

      <!-- SEGURIDAD -->
      <div class="card security">

        <h4>Seguridad</h4>

        <div class="security-grid">

          <div>
            <label>Contraseña</label>
            <input type="password" value="********" disabled>
            <small>Se recomienda usar una contraseña segura</small><br>

            <button class="change-pass" onclick="alert('Funcionalidad en desarrollo')">Cambiar contraseña</button>
          </div>

          <div class="delete-box">
            <h5>Eliminar cuenta</h5>
            <p>Elimina tu cuenta y todos los datos asociados permanentemente.</p>
            <button class="delete" onclick="confirmarEliminacion()">Eliminar</button>
          </div>

        </div>

      </div>

    </div>

  </main>

</div>

<script>
function confirmarEliminacion() {
  if(confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')) {
    alert('Funcionalidad en desarrollo');
  }
}
</script>

<script src="{{ asset('js/perfil.js') }}"></script>

</body>
</html>