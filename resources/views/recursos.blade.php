<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Recursos Financieros</title>
<link rel="stylesheet" href="{{ asset('css/Recursos.css') }}">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}">
        </div>

        <ul class="menu">
            <!--links-->
            <li><a href="{{ asset('dashboard') }}">🏠 Inicio</a></li>
            <li><a href="{{ asset('empresas') }}">🏢 Empresas</a></li>
        </ul>

        <div class="perfil"></div>
    </aside>

    <main class="contenido">

        <div class="header">
            <h2>Recursos</h2>
            <button class="guardar">Guardar progreso</button>
        </div>

        <div class="contenedor-card">
            <div class="card">

                <h3>Recursos Financieros</h3>

                <div class="info">💡 Información aquí</div>

                <div class="form">

                    <div class="fila">
                        <label>Monto inicial</label>
                        <input type="number">
                    </div>

                    <div class="fila">
                        <label>Flujo mensual estimado</label>
                        <input type="number">
                    </div>

                    <div class="fila">
                        <label>Costos fijos</label>
                        <input type="number">
                    </div>

                    <div class="fila">
                        <label>Costos variables</label>
                        <input type="number">
                    </div>

                </div>

                <div class="acciones">
                    <a href="{{ asset('materiales') }}" class="btn">⬅ Anterior</a>
                    <a href="{{ asset('calculoProducto') }}" class="btn">Siguiente ➡</a>
                </div>

            </div>
        </div>

    </main>

</div>
<script src="{{ asset('js/Recursos.js') }}"></script>
</body>
</html>