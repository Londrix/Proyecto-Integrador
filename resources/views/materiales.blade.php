<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Materia Prima e Insumos</title>
    <link rel="stylesheet" href="{{ asset('css/Materiales.css') }}">
</head>
<body>
<div class="layout">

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

    <main class="contenido">

        <div class="header">
            <h2>Azzienda</h2>
        </div>

        <div class="card">
            <h3>Materia prima e insumos del negocio</h3>

            <div class="info">
                💡 Agrega los materiales necesarios. Recuerda cuidar que el costo total no exceda tu capital inicial disponible.
            </div>

            @if(session('error'))
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('materiales.guardar') }}" method="POST">
                @csrf

                <div class="tabla-box">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo de Material</th>
                                <th>Cantidad</th>
                                <th>Unidad Medida</th>
                                <th>Precio Unitario</th>
                                <th>Costo Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            </tbody>
                    </table>

                    <button type="button" class="agregar" onclick="agregarFila()">+ Agregar material</button>
                </div>

                <div class="total-box">
                    Total inversión materiales: $<span id="totalGeneral">0.00</span>
                </div>

                <div class="acciones">
                    <a href="{{ route('recursos.index') }}" class="btn">⬅ Anterior</a>
                    <button type="submit" class="btn" style="border: none; cursor: pointer; background: #18d2e3; color: white;">
                        Guardar y Siguiente ➡
                    </button>
                </div>
            </form>

        </div>
    </main>
</div>

<script>
    let contadorFilas = 0;

    // Función para añadir una fila con inputs indexados para que Laravel los reciba como Array
    function agregarFila() {
        const tbody = document.getElementById('tbody');
        const fila = document.createElement('tr');
        fila.id = `fila-${contadorFilas}`;

        fila.innerHTML = `
            <td>
                <input type="text" name="materiales[${contadorFilas}][nombre]" placeholder="Ej: Harina" required style="width: 100%; padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
            </td>
            <td>
                <select name="materiales[${contadorFilas}][tipo]" required style="width: 100%; padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
                    <option value="Directo">Materia Prima Directa</option>
                    <option value="Indirectos">Insumo Indirecto</option>
                    <option value="Utensilio">Utensilio / Herramienta</option>
                </select>
            </td>
            <td>
                <input type="number" name="materiales[${contadorFilas}][cantidad]" step="0.01" min="0.01" placeholder="0" class="input-cantidad" oninput="calcularCostoFila(${contadorFilas})" required style="width: 80px; padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
            </td>
            <td>
                <input type="text" name="materiales[${contadorFilas}][unidad_medida]" placeholder="Ej: Kg, Pza" required style="width: 80px; padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
            </td>
            <td>
                <input type="number" name="materiales[${contadorFilas}][precio]" step="0.01" min="0.00" placeholder="0.00" class="input-precio" oninput="calcularCostoFila(${contadorFilas})" required style="width: 90px; padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
            </td>
            <td>
                $<span id="costoTotalFila-${contadorFilas}" class="costo-total-fila">0.00</span>
            </td>
            <td>
                <button type="button" onclick="eliminarFila(${contadorFilas})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">🗑️</button>
            </td>
        `;

        tbody.appendChild(fila);
        contadorFilas++;
    }

    // Calcula el subtotal multiplicando cantidad por precio unitario
    function calcularCostoFila(id) {
        const fila = document.getElementById(`fila-${id}`);
        const cantidad = parseFloat(fila.querySelector('.input-cantidad').value) || 0;
        const precio = parseFloat(fila.querySelector('.input-precio').value) || 0;
        
        const costoTotal = cantidad * precio;
        document.getElementById(`costoTotalFila-${id}`).innerText = costoTotal.toFixed(2);
        
        calcularTotalGeneral();
    }

    // Remueve una fila de la tabla
    function eliminarFila(id) {
        const fila = document.getElementById(`fila-${id}`);
        if (fila) {
            fila.remove();
            calcularTotalGeneral();
        }
    }

    // Suma todos los subtotales para mostrar el total general
    function calcularTotalGeneral() {
        let total = 0;
        const subtotales = document.querySelectorAll('.costo-total-fila');
        subtotales.forEach(span => {
            total += parseFloat(span.innerText) || 0;
        });
        document.getElementById('totalGeneral').innerText = total.toFixed(2);
    }

    // Crear una primera fila por defecto al cargar la vista
    document.addEventListener('DOMContentLoaded', function() {
        agregarFila();
    });
</script>
</body>
</html>