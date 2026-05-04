<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculos de producto</title>
    <link rel="stylesheet" href="{{ asset('css/calculos.css') }}">
</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <div class="triangulo"></div>
            <span class="marca">Azzenda</span>
        </div>

        <nav class="menu">
            <a href="{{ asset('dashboard') }}">Inicio</a>
            <a href="{{ asset('empresas') }}">Empresas</a>
        </nav>

        <div class="user"></div>
    </aside>

    <!-- CONTENIDO -->
    <main class="main">

        <h2 class="titulo">Cálculos de producto</h2>

        <div class="panel">

            <div class="panel-title">
                💰 Cálculos del producto
            </div>

            <div class="panel-content">

                <!-- DATOS -->
                <div class="card">
                    <div class="card-header">Datos del producto</div>

                    <form method="GET" action="#">
                        @csrf

                        <div class="form-row">
                            <label>Costo total de producción ($)</label>
                            <input type="text" name="costo" value="20.00">
                        </div>

                        <div class="form-row">
                            <label>Cantidad de unidades</label>
                            <input type="text" name="cantidad">
                        </div>

                        <div class="form-row">
                            <label>Margen de ganancias (%)</label>
                            <input type="text" name="margen">
                        </div>

                        <div class="btn-box">
                            <a href="{{ asset('resumen') }}" class="btn">Finalizar y ver resumen</a>
                            </a>
                            
                        </div>
                    </form>
                </div>

                <!-- RESULTADOS -->
                <div class="card">
                    <div class="card-header">Resultados</div>

                    <div class="results">

                        <div class="left">
                            Costo por unidad:
                            <span>${{ $costoUnidad ?? '0.00' }}</span>
                        </div>

                        <div class="divider"></div>

                        <div class="right">
                            <p>Precio de venta por unidad:
                                <span>${{ $precioVenta ?? '0.00' }}</span>
                            </p>
                            <p>Ingreso total estimado:
                                <span>${{ $ingresoTotal ?? '0.00' }}</span>
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>