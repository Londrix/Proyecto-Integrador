<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('css/Diseno.css') }}">
  <title>Azzienda</title>
</head>
<body>

<div class="app">

  <aside class="sidebar">
    <div>
      <h2>Azzienda</h2>
      <a href="{{ asset('dashboard') }}"><p>🏠 Inicio</p></a>
      <a href="{{ asset('empresas') }}"><p>🏢 Empresas</p></a>
    </div>

    <div>
      <a href="{{ asset('Perfil') }}">👤</a>
    </div>
  </aside>

  <main class="main">

    <div class="card">

      <div class="header">
        <h3>¿Qué has decidido?</h3>

        <p>
          Ahora que ya exploraste nuestras sugerencias
          (o tal vez ya tenías algo en mente)...
          ¡Cuéntanos! ¿Qué idea tienes?
        </p>
      </div>

      <form action="{{ route('oferta.guardar') }}" method="POST">
        @csrf

        <div class="grid">

          <div>

            <label>Tipo de oferta</label>

            <select name="tipo_oferta">
              <option value="">Selecciona...</option>
              <option value="Producto">Producto</option>
              <option value="Servicio">Servicio</option>
            </select>

            <p class="help">
              (Menú desplegable para elegir producto o servicio)
            </p>

            <label>Nombre</label>

            <input type="text" name="nombre">

          </div>

          <div>

            <label>Descripción</label>

            <textarea name="descripcion"></textarea>

          </div>

        </div>

        <div class="actions">

          <a href="{{ asset('dashboard') }}" class="btn">
            ⬅ Anterior
          </a>

          <button type="submit" class="btn">
            Siguiente ➡
          </button>

        </div>

      </form>

      @if(session('success'))
        <p style="color:white; margin-top:10px;">
          {{ session('success') }}
        </p>
      @endif

    </div>

  </main>

</div>

</body>
</html>