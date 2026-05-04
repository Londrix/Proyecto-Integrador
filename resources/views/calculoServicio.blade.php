<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materiales</title>

    <link rel="stylesheet" href="{{ asset('css/calculos-servicio.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inria+Sans:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<body>

<header class="topbar">
    <div class="logo-container">
        <img src="img/logo.png">
        <h2>Azzienda</h2>
    </div>

    <button class="guardar">Guardar progreso</button>

    <button class="menu-toggle">
        <i class="fa-solid fa-bars"></i>
    </button>
</header>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <ul class="menu">
            <li onclick="irInicio()"><i class="fa-solid fa-house"></i> Inicio</li>
            <li onclick="irEmpresas()"><i class="fa-solid fa-building"></i> Empresas</li>
            <li onclick="irAjustes()"><i class="fa-solid fa-gear"></i> Ajustes</li>
        </ul>

        <div class="sidebar-user">
            <i class="fa-solid fa-circle-user"></i>
        </div>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">

        <div class="card-title">
            <h3>🏷️ Cálculos del servicio</h3>
        </div>

    <!-- FORMULARIO -->
 <div class="form-container">

    <!-- FORMULARIO -->
    <div class="form-box">

        <h3 class="form-title">Cálculos del servicio</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Costo total de materiales</label>
                <input type="number">
            </div>

            <div class="form-group">
                <label>Ingreso mensual deseado</label>
                <input type="number">
            </div>

            <div class="form-group">
                <label>Horas que dura el servicio</label>
                <input type="number">
            </div>

            <div class="form-group">
                <label>Horas productivas al mes</label>
                <input type="number">
            </div>

        </div>
    </div>

    <!-- RESULTADOS -->
    <div class="form-box">

        <h3 class="form-title">Resultados</h3>

        <div class="form-grid">

            <div class="resultado">
                <p>Costo por hora:</p>
            </div>

            <div class="resultado">
                <p>Mano de obra:</p>
            </div>

            <div class="resultado">
                <p>Costo total:</p>
            </div>

            <div class="resultado">
                <p>Precio de venta:</p>
            </div>

        </div>
    </div>

</div>

<!-- BOTÓN FINAL -->
<div class="finalizar">
    <a href="{{ asset('resumen') }}" class="btn">Finalizar y ver resumen</a>
</div>

    </main>

</div>

<script>
    const toggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    toggle.addEventListener("click", () => {
        sidebar.classList.toggle("active");
    });
</script>

<script src="script.js"></script>
<script src="https://kit.fontawesome.com/a161c43fe4.js" crossorigin="anonymous"></script>

</body>
</html>