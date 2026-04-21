<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Materia Prima</title>
<link rel="stylesheet" href="{{ asset('css/Materiales.css') }}">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}">
        </div>

        <ul class="menu">
            <li onclick="window.location.href='{{ route('inicio') }}'">🏠 Inicio</li>
            <li onclick="window.location.href='{{ route('empresas') }}'">🏢 Empresas</li>
            <li onclick="window.location.href='{{ route('ajustes') }}'">⚙️ Ajustes</li>
        </ul>

        <div class="perfil"></div>
    </aside>

    <main class="contenido">

        <div class="header">
            <h2>Azzientda</h2>
            <button class="guardar">Guardar progreso</button>
        </div>

        <div class="contenedor-card">

            <div class="card">

                <h3>Materia prima e insumos del producto</h3>

                <div class="info">💡 Información aquí</div>

                <table id="tabla">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                            <th>Precio</th>
                            <th>Costo total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="tbody"></tbody>
                </table>

                <button class="agregar" onclick="agregarFila()">+ Agregar material</button>

                <div class="total-box">
                    Total materia prima: $<span id="totalGeneral">0</span>
                </div>

                <div class="acciones">
                    <button class="btn prev" onclick="window.location.href='{{ route('inicio') }}'">◀ Anterior</button>
                    <button class="btn next">Siguiente ▶</button>
                </div>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('js/Materiales.js') }}"></script>
</body>
</html>