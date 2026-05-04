<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materiales</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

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

    <button class="menu-toggle">
        <i class="fa-solid fa-bars"></i>
    </button>
</header>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <ul class="menu">
            <li onclick="irDashboard()"><i class="fa-solid fa-house"></i> Inicio</li>
            <li onclick="irEmpresas()"><i class="fa-solid fa-building"></i> Empresas</li>
        </ul>

        <div class="sidebar-user">
            <a href="{{ asset('Perfil') }}">
                <i class="fa-solid fa-circle-user"></i>
            </a>
        </div>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">

<main class="content">

    <!-- BIENVENIDA -->
    <div class="welcome-card">

        <div class="welcome-text">

            <h2><strong>Bienvenido</strong> a Azzienda</h2>

            <p>Administra y organiza tus negocios virtuales</p>

        </div>

        <div class="welcome-action">
            <a href="{{ asset ('nombre') }}">
                 <button class="btn-create">+ Crear empresa</button>
            </a>
           
        </div>

    </div>

    <!-- TITULO SECCIÓN -->
    <div class="card-title">
        <h3>Tus simulaciones</h3>
    </div>

    <!-- TARJETAS -->
    <div class="dashboard-grid">

        <div class="company-card">
            <div class="company-img"></div>
            <div class="company-name">Empresa 1</div>
        </div>

        <div class="company-card">
            <div class="company-img"></div>
            <div class="company-name">Empresa 2</div>
        </div>

        <div class="company-card">
            <div class="company-img"></div>
            <div class="company-name">Empresa 3</div>
        </div>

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