<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculos de Servicio</title>
    <link rel="stylesheet" href="{{ asset('css/calculos-servicio.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inria+Sans:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<body>

<header class="topbar">
    <div class="logo-container">
        <img src="{{ asset('img/logo.png') }}">
        <h2>Azzienda</h2>
    </div>
    <button class="guardar">Guardar progreso</button>
    <button class="menu-toggle">
        <i class="fa-solid fa-bars"></i>
    </button>
</header>

<div class="layout">

    <aside class="sidebar">
        <ul class="menu">
            <li><a href="{{ route('dashboard') }}" style="color:inherit; text-decoration:none;"><i class="fa-solid fa-house"></i> Inicio</a></li>
            <li><a href="{{ route('empresa.index') }}" style="color:inherit; text-decoration:none;"><i class="fa-solid fa-building"></i> Empresas</a></li>
            <li><i class="fa-solid fa-gear"></i> Ajustes</li>
        </ul>
        <div class="sidebar-user">
            <i class="fa-solid fa-circle-user"></i>
        </div>
    </aside>

    <main class="content">

        <div class="card-title">
            <h3>🏷️ Cálculos del servicio</h3>
        </div>

        <form action="{{ route('calculos.servicio.calcular') }}" method="POST">
            @csrf

            <div class="form-container">

                <div class="form-box">
                    <h3 class="form-title">Variables del simulador</h3>

                    <div class="form-grid">
                        
                        <div class="form-group">
                            <label>Costo total de materiales ($)</label>
                            <input type="number" id="js_materiales" name="total_materiales" value="{{ $totalMateriales }}" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                            <input type="hidden" id="js_costos_fijos" value="{{ $recursoServicio->costos_fijos }}">
                            <small style="color: #666;">Calculado de tus pasos anteriores.</small>
                        </div>

                        <div class="form-group">
                            <label>Ingreso mensual deseado ($)</label>
                            <input type="number" id="js_ingreso_deseado" name="ingreso_deseado" step="0.01" min="0" placeholder="Ej: 15000" oninput="calcularSimulacion()" required>
                        </div>

                        <div class="form-group">
                            <label>Horas que dura el servicio (Hrs)</label>
                            <input type="number" id="js_duracion" name="horas_duracion_servicio" step="0.1" min="0.1" placeholder="Ej: 5" oninput="calcularSimulacion()" required>
                        </div>

                        <div class="form-group">
                            <label>Horas productivas al mes (Hrs)</label>
                            <input type="number" id="js_horas_mes" name="horas_productivas_mes" placeholder="Ej: 160" oninput="calcularSimulacion()" required>
                        </div>

                        <div class="form-group">
                            <label>Margen de ganancia deseado (%)</label>
                            <input type="number" id="js_margen" name="margen_ganancia" min="0" max="99" placeholder="Ej: 35" oninput="calcularSimulacion()" required>
                        </div>

                    </div>
                </div>

                <div class="form-box">
                    <h3 class="form-title">Resultados de simulación (Vista Previa)</h3>

                    <div class="form-grid">
                        <div class="resultado" style="background: #fff; padding: 12px; border-radius: 6px; border-left: 4px solid #18d2e3;">
                            <p><strong>Costo por hora:</strong> $<span id="lbl_costo_hora">0.00</span></p>
                        </div>

                        <div class="resultado" style="background: #fff; padding: 12px; border-radius: 6px; border-left: 4px solid #18d2e3;">
                            <p><strong>Mano de obra:</strong> $<span id="lbl_mano_obra">0.00</span></p>
                        </div>

                        <div class="resultado" style="background: #fff; padding: 12px; border-radius: 6px; border-left: 4px solid #ffb300;">
                            <p><strong>Costo operativo total:</strong> $<span id="lbl_costo_total">0.00</span></p>
                        </div>

                        <div class="resultado" style="background: #e1f7f9; padding: 15px; border-radius: 6px; border-left: 4px solid #198754;">
                            <p style="font-size: 1.15rem; color: #0f5132;"><strong>Precio de venta final:</strong> <span style="font-weight: bold;">$<span id="lbl_precio_final">0.00</span></span></p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="finalizar" style="margin-top: 30px; text-align: center;">
                <button type="submit" class="btn" style="border: none; padding: 15px 40px; font-size: 1.1rem; background: #198754; color: white; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                    Finalizar y ver resumen ➡
                </button>
            </div>
            
        </form>

    </main>
</div>

<script>
    function calcularSimulacion() {
        // Capturar los valores numéricos ingresados en el formulario
        const materiales = parseFloat(document.getElementById('js_materiales').value) || 0;
        const costosFijosMensuales = parseFloat(document.getElementById('js_costos_fijos').value) || 0;
        
        const ingresoDeseado = parseFloat(document.getElementById('js_ingreso_deseado').value) || 0;
        const horasDuracion = parseFloat(document.getElementById('js_duracion').value) || 0;
        const horasMes = parseFloat(document.getElementById('js_horas_mes').value) || 0;
        const margenGanancia = parseFloat(document.getElementById('js_margen').value) || 0;

        // Si faltan horas productivas para evitar dividir entre cero, salimos
        if (horasMes <= 0) return;

        // 📊 FÓRMULAS DEL PDF PROCESADAS EN TIEMPO REAL
        
        // 1. Costo por hora
        const costoPorHora = (ingresoDeseado + costosFijosMensuales) / horasMes;
        
        // 2. Costo de mano de obra
        const costoManoObra = costoPorHora * horasDuracion;
        
        // 3. Costo operativo total
        const costoTotalServicio = materiales + costoManoObra;
        
        // 4. Precio de venta sugerido con el margen aplicado
        let precioVentaFinal = 0;
        if (margenGanancia < 100) {
            precioVentaFinal = (costoTotalServicio / (100 - margenGanancia)) * 100;
        }

        // 🔄 INYECTAR LOS RESULTADOS EN LAS TARJETAS VISUALES
        document.getElementById('lbl_costo_hora').innerText = costoPorHora.toFixed(2);
        document.getElementById('lbl_mano_obra').innerText = costoManoObra.toFixed(2);
        document.getElementById('lbl_costo_total').innerText = costoTotalServicio.toFixed(2);
        document.getElementById('lbl_precio_final').innerText = precioVentaFinal.toFixed(2);
    }

    // Toggle de la Sidebar
    const toggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");
    toggle.addEventListener("click", () => {
        sidebar.classList.toggle("active");
    });
</script>

</body>
</html>