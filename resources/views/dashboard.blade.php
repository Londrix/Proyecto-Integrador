<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}">
        </div>

        <nav class="menu">
            <a href="#"><i class="fa fa-home"></i> Inicio</a>
            <a href="#"><i class="fa fa-building"></i> Empresas</a>
        </nav>

        <div class="perfil">
            <i class="fa fa-user"></i>
        </div>
    </aside>


    <!-- CONTENIDO -->
    <main class="contenido">

        <div class="card">

            <!-- HEADER -->
            <div class="top">
                <div>
                    <h2><strong>Bienvenido</strong> a Azzienda</h2>
                    <p>Administra y organiza tus negocios virtuales.</p>
                </div>

                <button class="btn-crear">
                    <i class="fa fa-plus"></i> Crear empresa
                </button>
            </div>

            <!-- TÍTULO -->
            <h3 class="titulo">Tus simulaciones</h3>

            <!-- CARDS EMPRESAS -->
            <div class="empresas">

                <!-- CARD -->
                <div class="empresa">
                    <img src="{{ asset('img/empresa.png') }}">
                    <span>Empresa 1</span>
                </div>

                <div class="empresa">
                    <img src="{{ asset('img/empresa.png') }}">
                    <span>Empresa 2</span>
                </div>

                <div class="empresa">
                    <img src="{{ asset('img/empresa.png') }}">
                    <span>Empresa 3</span>
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>