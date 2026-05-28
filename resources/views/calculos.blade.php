<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculos de producto</title>
    <link rel="stylesheet" href="{{ asset('css/calculos.css') }}">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <div class="logo">
            <div class="triangulo"></div>
            <span class="marca">Azzienda</span>
        </div>

        <nav class="menu">
            <a href="{{ asset('dashboard') }}">Inicio</a>
            <a href="{{ asset('empresas') }}">Empresas</a>
        </nav>

        <div class="user"></div>
    </aside>

    <main class="main">

        <h2 class="titulo">Cálculos de producto</h2>

        <div class="panel">

            <div class="panel-title">
                💰 Cálculos del producto
            </div>

            <div class="panel-content">

                <div class="card">

                    <div class="card-header">
                        Datos del producto
                    </div>

                    <form action="{{ route('calculos.producto.guardar') }}" method="POST">
                        @csrf

                        <div class="form-row">
                            <label>Costo total de producción de materiales ($)</label>
                            <input 
                                type="number" 
                                id="js_costo_total" 
                                name="costo_total" 
                                value="{{ $totalMateriales }}" 
                                readonly 
                                style="background-color: #e9ecef; cursor: not-allowed;"
                            >
                            <small style="color: #666; display:block; margin-top:4px;">Arrastrado de tu catálogo de materiales.</small>
                        </div>

                        <div class="form-row">
                            <label>Cantidad de unidades a producir</label>
                            <input 
                                type="number" 
                                id="js_cantidad" 
                                name="cantidad" 
                                placeholder="Ej: 100"
                                value="{{ old('cantidad') }}" 
                                oninput="simularProducto()" 
                                required
                            >
                        </div>

                        <div class="form-row">
                            <label>Margen de ganancias deseado (%)</label>
                            <input 
                                type="number" 
                                id="js_margen" 
                                name="margen_ganancia" 
                                placeholder="Ej: 30"
                                min="0" 
                                max="99"
                                value="{{ old('margen_ganancia') }}" 
                                oninput="simularProducto()" 
                                required
                            >
                        </div>

                        <div class="btn-box" style="margin-top: 20px;">
                            <button type="submit" class="btn" style="background: #198754; color: white; border: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; cursor: pointer;">
                                Finalizar y ver resumen ➡
                            </button>
                        </div>

                    </form>

                </div>

                <div class="card">

                    <div class="card-header">
                        Resultados (Vista Previa)
                    </div>

                    <div class="results">

                        <div class="left">
                            Costo por unidad:
                            <br>
                            <span style="font-size: 1.8rem; color: #18d2e3; font-weight: bold;">
                                $<span id="lbl_costo_unidad">0.00</span>
                            </span>
                        </div>

                        <div class="divider"></div>

                        <div class="right">

                            <p style="margin-bottom: 12px;">
                                Precio de venta unitario:
                                <br>
                                <span style="font-size: 1.4rem; color: #198754; font-weight: bold;">
                                    $<span id="lbl_precio_venta">0.00</span>
                                </span>
                            </p>

                            <p>
                                Ingreso total estimado:
                                <br>
                                <span style="font-size: 1.4rem; color: #ffb300; font-weight: bold;">
                                    $<span id="lbl_ingreso_total">0.00</span>
                                </span>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

<script>
    function simularProducto() {
        // Obtenemos los valores de los inputs
        const costoTotal = parseFloat(document.getElementById('js_costo_total').value) || 0;
        const cantidad = parseFloat(document.getElementById('js_cantidad').value) || 0;
        const margen = parseFloat(document.getElementById('js_margen').value) || 0;

        // Evitamos divisiones entre cero si aún no escriben la cantidad
        if (cantidad <= 0) return;

        // formulas para cálculos en tiempo real
        // Costo Unitario = Costo Total / Cantidad
        const costoUnidad = costoTotal / cantidad;

        // Precio de Venta Unitario = (Costo Unidad / (100 - Margen)) * 100
        let precioVentaUnitario = 0;
        if (margen < 100) {
            precioVentaUnitario = (costoUnidad / (100 - margen)) * 100;
        }

        // Ingreso Total Estimado = Precio de Venta Unitario * Cantidad
        const ingresoTotal = precioVentaUnitario * cantidad;

        // Actualizamos los resultados en la vista
        document.getElementById('lbl_costo_unidad').innerText = costoUnidad.toFixed(2);
        document.getElementById('lbl_precio_venta').innerText = precioVentaUnitario.toFixed(2);
        document.getElementById('lbl_ingreso_total').innerText = ingresoTotal.toFixed(2);
    }
</script>

</body>
</html>