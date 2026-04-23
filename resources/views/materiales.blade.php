<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Materia Prima</title>
<script src="{{ asset('js/Materiales.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/Materiales.css') }}">
</head>
<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}">
        </div>

        <nav class="menu">
            <a href="{{ asset('dashboard') }}">🏠 Inicio</a>
            <a href="{{ asset('empresas') }}">🏢 Empresas</a>
        </nav>

        <div class="perfil">
            <a href="{{ asset('Perfil') }}">👤</a>
        </div>
    </aside>


    <!-- CONTENIDO -->
    <main class="contenido">

        <!-- HEADER -->
        <div class="header">
            <h2>Azzienda</h2>
        </div>

        <!-- CARD PRINCIPAL -->
        <div class="card">

            <h3>Materia prima e insumos del producto</h3>

            <div class="info">
                💡 Agrega los materiales que se necesitan para tu negocio.
            </div>

            <!-- TABLA -->
            <div class="tabla-box">
                <table>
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
            </div>

            <!-- TOTAL -->
            <div class="total-box">
                Total materia prima: $<span id="totalGeneral">0</span>
            </div>

            <!-- BOTONES -->
            <div class="acciones">
                <a href="{{ asset('oferta') }}" class="btn">⬅ Anterior</a>
                <a href="{{ asset('recursos') }}" class="btn">Siguiente ➡</a>
            </div>

        </div>

    </main>
</div>

<script>
    
</script>
</body>
</html>