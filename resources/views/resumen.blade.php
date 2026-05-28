<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen del proyecto</title>
    <link rel="stylesheet" href="{{ asset('css/resumen.css') }}">
</head>
<body>

<div class="main">

    <h2 class="titulo">Resumen del proyecto</h2>

    <div class="card-principal">

        <!-- DATOS EMPRESA -->
        <div class="seccion">
            <h3>Datos de la empresa</h3>

            <div class="grid-2">

                <div class="box">
                    <p><strong>Ejemplo</strong></p>
                    <p>Nombre de la empresa:   </p>
                    <p>Giro:  </p>
                </div>

                <div class="box">
                    <p>Tipo de oferta: Producto</p>
                    <p>Nombre del producto/servicio: Lonches</p>
                </div>

            </div>
        </div>

        <!-- MATERIALES -->
        <div class="seccion">
            <h3>Materiales</h3>

            <div class="tabla">
                <h4>Insumos directos</h4>
                <table>
                    <tr>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                    </tr>
                    <tr>
                        <td>Pan francés</td>
                        <td>1 pz</td>
                        <td>$12.00 MXN</td>
                    </tr>
                </table>

                <h4>Insumos indirectos</h4>
                <table>
                    <tr>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                    </tr>
                    <tr>
                        <td>Aceite</td>
                        <td>1 pz</td>
                        <td>$40.00 MXN</td>
                    </tr>
                </table>

                <h4>Utensilios</h4>
                <table>
                    <tr>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                    </tr>
                    <tr>
                        <td>Cuchillo</td>
                        <td>1 pz</td>
                        <td>$30.00 MXN</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- RECURSOS -->
        <div class="seccion">
            <h3>Recursos financieros</h3>

            <div class="grid-2">
                <div class="box">
                    <p>Monto inicial: $20,000 MXN</p>
                    <p>Flujo mensual estimado: $8,000 MXN</p>
                </div>

                <div class="box">
                    <p>Costos fijos: $1,500 MXN</p>
                    <p>Costos variables: $1,200 MXN</p>
                </div>
            </div>
        </div>

        <!-- RESULTADOS -->
        <div class="seccion">
            <h3>Resultados</h3>

            <div class="grid-2">
                <div class="box">
                    <p>Costo total: $70.00 MXN</p>
                    <p>Precio de venta: $91.00 MXN</p>
                </div>

                <div class="box">
                    <p>Margen de ganancia: 30%</p>
                </div>
            </div>
        </div>

        <!-- BOTONES -->
        <div class="botones">
            <a href="{{ asset('dashboard') }}" class="btn">Inicio</a>
            
<a href="{{ route('resumen.pdf') }}" class="btn">
    Guardar PDF
</a>
            <button class="btn btn-dia">Pasar al día siguiente</button>
        </div>

    </div>

</div>

</body>
</html>