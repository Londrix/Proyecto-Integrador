<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursos Financieros</title>
</head>

<body>

    <h1>Recursos Financieros de Producto</h1>

    @if(session('success'))

        <p>
            {{ session('success') }}
        </p>

    @endif

    <form action="/recursos-producto" method="POST">

        @csrf

        <input
            type="text"
            name="nombre_producto"
            placeholder="Nombre del producto"
            required
        >

        <br><br>

        <input
            type="number"
            step="0.01"
            name="costo_produccion"
            placeholder="Costo de producción"
            required
        >

        <br><br>

        <input
            type="number"
            step="0.01"
            name="precio_venta"
            placeholder="Precio de venta"
            required
        >

        <br><br>

        <input
            type="number"
            name="cantidad"
            placeholder="Cantidad"
            required
        >

        <br><br>

        <button type="submit">
            Guardar
        </button>

    </form>

    <hr>

    <h2>Productos Guardados</h2>

    <table border="1" cellpadding="10">

        <thead>

            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Costo</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Ganancia</th>
            </tr>

        </thead>

        <tbody>

            @foreach($recursos as $recurso)

                <tr>

                    <td>{{ $recurso->id }}</td>

                    <td>{{ $recurso->nombre_producto }}</td>

                    <td>${{ $recurso->costo_produccion }}</td>

                    <td>${{ $recurso->precio_venta }}</td>

                    <td>{{ $recurso->cantidad }}</td>

                    <td>${{ $recurso->ganancia }}</td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>