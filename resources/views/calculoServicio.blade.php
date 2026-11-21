@extends('layouts.app')

@section('title', 'Cálculos de Servicio | Azzienda')

@section('styles')
{{-- CDN de FontAwesome para la iconografía interactiva --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<!-- CONTENEDOR PRINCIPAL: Formato Dashboard unificado de Azzienda -->
<div class="flex min-h-screen bg-white" style="width: 100vw; overflow-x: hidden;">

    <!-- ==========================================
       SIDEBAR (Barra Lateral Fija Compartida)
       ========================================== -->
    <aside class="flex flex-col justify-between p-5 sidebar" 
           style="width: 260px; background-color: var(--color-dark); min-height: 100vh; flex-shrink: 0; transition: all 0.3s ease;">
        <div>
            <!-- Logo Corporativo -->
            <h2 class="uppercase tracking-wider mb-6" style="color: var(--color-info); font-size: 1.8rem; font-family: var(--font-titles);">
                Azzienda
            </h2>

            <!-- Menú de Navegación -->
            <ul class="flex flex-col gap-3" style="list-style: none; padding: 0;">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold no-underline rounded-lg flex items-center gap-3 w-full" 
                       style="color: var(--color-white); padding: 12px 15px; background-color: rgba(255,255,255,0.05); transition: background 0.2s;">
                        <i class="fa-solid fa-house" style="color: var(--color-accent);"></i> Inicio
                    </a>
                </li>
            </ul>
        </div>

        <!-- Perfil de Usuario en Barra Lateral -->
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
            <a href="{{ route('perfil.show') }}" class="text-sm font-bold no-underline flex items-center gap-3" 
               style="color: var(--color-accent); font-family: var(--font-body);">
                <i class="fa-solid fa-circle-user" style="font-size: 1.2rem;"></i> Perfil
            </a>
        </div>
    </aside>


    <!-- ==========================================
       MAIN CONTENT (Área del Simulador Operativo)
       ========================================== -->
    <main class="flex flex-col w-full" style="background-color: var(--color-white);">

        <!-- TOP BAR: Barra Superior Uniforme -->
        <div class="flex items-center justify-between p-5 w-full" 
             style="border-bottom: 1px solid rgba(39, 30, 34, 0.08); background-color: var(--color-white);">
            
            <div class="flex items-center gap-3">
                <!-- Hamburguesa responsive -->
                <button class="menu-toggle" style="background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--color-dark); display: none;">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h2 style="font-size: 1.5rem; margin: 0; font-family: var(--font-titles);">Azzienda</h2>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="text-sm font-bold rounded-lg btn-custom" style="padding: 8px 16px; background-color: var(--color-bg-app); border: 1.5px solid var(--color-dark); color: var(--color-dark);">
                    Guardar progreso
                </button>
            </div>
        </div>


        <!-- CUERPO CENTRAL DE LA CALCULADORA -->
        <div class="p-8 w-full mx-auto flex flex-col gap-6" style="max-width: 1050px; margin: 0 auto;">

            <!-- Título de Sección -->
            <div style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0; font-family: var(--font-body);">
                    🏷️ Cálculos del servicio
                </h3>
            </div>


            <form action="{{ route('calculos.servicio.calcular') }}" method="POST" class="w-full">
                @csrf

                <!-- GRID PARALELO PRINCIPAL -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start w-full">

                    <!-- COLUMNA IZQUIERDA: INPUTS (Variables del Simulador) -->
                    <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                        <h4 class="mb-4" style="font-size: 1.2rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                            Variables del simulador
                        </h4>

                        <div class="flex flex-col gap-4">
                            <!-- Input A: Costo de Materiales (Solo lectura) -->
                            <div class="flex flex-col">
                                <label class="text-sm font-semibold mb-2" style="opacity: 0.8;">Costo total de materiales ($)</label>
                                <div class="relative w-full">
                                    <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.4; color: var(--color-dark);">$</span>
                                    <input type="number" id="js_materiales" name="total_materiales" class="w-full p-5 bg-crema rounded-lg font-semibold" 
                                           style="border: none; padding-left: 30px; cursor: not-allowed; color: var(--color-dark); opacity: 0.7;" value="{{ $totalMateriales }}" readonly>
                                </div>
                                <input type="hidden" id="js_costos_fijos" value="{{ $recursoServicio->costos_fijos }}">
                                <small class="italic" style="color: var(--color-dark); opacity: 0.5; display: block; margin-top: 5px; font-size: 0.8rem;">
                                    Calculado de tus pasos anteriores.
                                </small>
                            </div>

                            <!-- Input B: Ingreso Mensual Deseado -->
                            <div class="flex flex-col">
                                <label for="js_ingreso_deseado" class="text-sm font-semibold mb-2">Ingreso mensual deseado ($)</label>
                                <div class="relative w-full">
                                    <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.4; color: var(--color-dark);">$</span>
                                    <input type="number" id="js_ingreso_deseado" name="ingreso_deseado" step="0.01" min="0" placeholder="Ej: 15000" 
                                           class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 30px;" oninput="calcularSimulacion()" required>
                                </div>
                            </div>

                            <!-- Input C: Duración del Servicio -->
                            <div class="flex flex-col">
                                <label for="js_duracion" class="text-sm font-semibold mb-2">Horas que dura el servicio (Hrs)</label>
                                <div class="relative w-full">
                                    <i class="fa-solid fa-clock absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                    <input type="number" id="js_duracion" name="horas_duracion_servicio" step="0.1" min="0.1" placeholder="Ej: 5" 
                                           class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 45px;" oninput="calcularSimulacion()" required>
                                </div>
                            </div>

                            <!-- Input D: Horas Productivas al Mes -->
                            <div class="flex flex-col">
                                <label for="js_horas_mes" class="text-sm font-semibold mb-2">Horas productivas al mes (Hrs)</label>
                                <div class="relative w-full">
                                    <i class="fa-solid fa-calendar-check absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                    <input type="number" id="js_horas_mes" name="horas_productivas_mes" placeholder="Ej: 160" 
                                           class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 45px;" oninput="calcularSimulacion()" required>
                                </div>
                            </div>

                            {{-- Agregar alerta visual de errores de validación arriba del formulario --}}
                            @if($errors->any())
                                <div class="rounded-lg p-4 mb-4 bg-red-100 border border-red-300 text-red-700">
                                    <ul class="list-disc pl-5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            {{-- Input corregido con el name correcto que espera ServicioController --}}
                            <div class="flex flex-col">
                                <label for="js_margen" class="text-sm font-semibold mb-2">Margen de ganancia deseado (%)</label>
                                <div class="relative w-full">
                                    <i class="fa-solid fa-percent absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                    <input type="number" id="js_margen" name="margen_ganancia" min="0" max="99" step="0.01" placeholder="Ej: 35" 
                                           class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 45px;" 
                                           value="{{ old('margen_ganancia') }}" oninput="calcularSimulacion()" required>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- COLUMNA DERECHA: TABLERO ANALÍTICO KPI (Resultados Vista Previa) -->
                    <div class="bg-crema rounded-xl p-6 shadow-lg flex flex-col justify-between" style="min-height: 580px; border: 1px solid rgba(39, 30, 34, 0.05);">
                        
                        <div>
                            <div class="flex items-center justify-between mb-2" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 8px;">
                                <h4 style="font-size: 1.15rem; color: var(--color-dark); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.7px; margin: 0;">
                                    <i class="fa-solid fa-chart-pie mr-2" style="color: var(--color-accent);"></i> Proyección del Servicio
                                </h4>
                                <span class="text-xs font-bold uppercase tracking-wider px-2 py-1 rounded" style="background-color: rgba(39, 30, 34, 0.05); color: var(--color-dark); opacity: 0.7;">
                                    Tiempo Real
                                </span>
                            </div>
                            <p style="font-family: var(--font-body); color: var(--color-dark); opacity: 0.65; font-size: 0.85rem; line-height: 1.4; margin-bottom: 20px;">
                                Simulación de tarifas por hora y punto de equilibrio financiero basados en el costo fijo arrastrado.
                            </p>
                        </div>

                        <!-- GRUPO DE KPI CARDS AVANZADOS -->
                        <div class="flex flex-col gap-4">
                            
                            <!-- KPI 1: Costo por Hora (Azul Menta) -->
                            <div class="relative overflow-hidden rounded-xl p-4 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 5px solid #18d2e3;">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-dark); opacity: 0.5; font-family: var(--font-titles);">Valor del Tiempo</span>
                                        <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Costo por Hora Técnico</h5>
                                    </div>
                                    <span style="font-size: 1.6rem; color: #14bdcc; font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                                        $<span id="lbl_costo_hora">0.00</span>
                                    </span>
                                </div>
                                <i class="fa-solid fa-hourglass-half absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                            </div>

                            <!-- KPI 2: Mano de Obra (Azul Menta) -->
                            <div class="relative overflow-hidden rounded-xl p-4 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 5px solid #18d2e3;">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-dark); opacity: 0.5; font-family: var(--font-titles);">Esfuerzo Asignado</span>
                                        <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Mano de Obra por Evento</h5>
                                    </div>
                                    <span style="font-size: 1.6rem; color: #14bdcc; font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                                        $<span id="lbl_mano_obra">0.00</span>
                                    </span>
                                </div>
                                <i class="fa-solid fa-user-gear absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                            </div>

                            <!-- KPI 3: Costo Operativo Total (Naranja Melón) -->
                            <div class="relative overflow-hidden rounded-xl p-4 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 5px solid var(--color-accent);">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-dark); opacity: 0.5; font-family: var(--font-titles);">Sostenibilidad Base</span>
                                        <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Costo Operativo Total</h5>
                                    </div>
                                    <span style="font-size: 1.6rem; color: var(--color-accent); font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                                        $<span id="lbl_costo_total">0.00</span>
                                    </span>
                                </div>
                                <i class="fa-solid fa-scale-balanced absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                            </div>

                            <!-- KPI 4: Precio Final Sugerido (Verde Salvia Institucional) -->
                            <div class="relative overflow-hidden rounded-xl p-4 transition-all" style="background-color: #e1f7f9; border: 1px solid rgba(25, 135, 84, 0.15); border-left: 5px solid var(--color-success); box-shadow: 0 4px 15px rgba(25, 135, 84, 0.05);">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-success); font-family: var(--font-titles);">Precio de Venta Final</span>
                                        <h5 class="font-bold text-sm" style="margin: 0; color: #0f5132; font-family: var(--font-body);">Tarifa Comercial al Público</h5>
                                    </div>
                                    <span style="font-size: 1.8rem; color: var(--color-success); font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                                        $<span id="lbl_precio_final">0.00</span>
                                    </span>
                                </div>
                                <i class="fa-solid fa-wallet absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.04; color: var(--color-success);"></i>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- FILA DE ENVIÓ INFERIOR DEBAJO DEL GRID -->
                <div style="display: flex; justify-content: center; width: 100%; margin-top: 30px;">
                    <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider text-center" 
                            style="background-color: var(--color-success); color: var(--color-dark); padding: 15px 45px; border: none; font-family: var(--font-titles); font-size: 1.15rem; cursor: pointer; min-width: 260px;">
                        Finalizar y ver resumen ➡
                    </button>
                </div>

            </form>

        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
    // Motor analítico de cálculo para servicios
    function calcularSimulacion() {
        const materiales = parseFloat(document.getElementById('js_materiales').value) || 0;
        const costosFijosMensuales = parseFloat(document.getElementById('js_costos_fijos').value) || 0;
        
        const ingresoDeseado = parseFloat(document.getElementById('js_ingreso_deseado').value) || 0;
        const horasDuracion = parseFloat(document.getElementById('js_duracion').value) || 0;
        const horasMes = parseFloat(document.getElementById('js_horas_mes').value) || 0;
        const margenGanancia = parseFloat(document.getElementById('js_margen').value) || 0;

        if (horasMes <= 0) {
            document.getElementById('lbl_costo_hora').innerText = "0.00";
            document.getElementById('lbl_mano_obra').innerText = "0.00";
            document.getElementById('lbl_costo_total').innerText = "0.00";
            document.getElementById('lbl_precio_final').innerText = "0.00";
            return;
        }

        // Operaciones aritméticas financieras
        const costoPorHora = (ingresoDeseado + costosFijosMensuales) / horasMes;
        const costoManoObra = costoPorHora * horasDuracion;
        const costoTotalServicio = materiales + costoManoObra;
        
        let precioVentaFinal = 0;
        if (margenGanancia < 100) {
            precioVentaFinal = (costoTotalServicio / (100 - margenGanancia)) * 100;
        }

        // Render reactivo en el panel derecho KPI
        document.getElementById('lbl_costo_hora').innerText = costoPorHora.toFixed(2);
        document.getElementById('lbl_mano_obra').innerText = costoManoObra.toFixed(2);
        document.getElementById('lbl_costo_total').innerText = costoTotalServicio.toFixed(2);
        document.getElementById('lbl_precio_final').innerText = precioVentaFinal.toFixed(2);
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Ejecución inicial reactiva
        calcularSimulacion();

        // Manejo interactivo de focos dinámicos en los inputs
        const inputs = document.querySelectorAll('.input-custom');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.style.outline = "none";
                input.style.borderColor = "var(--color-accent)";
                input.style.boxShadow = "0 0 0 3px rgba(245, 173, 117, 0.2)";
            });
            input.addEventListener('blur', () => {
                input.style.borderColor = "rgba(39, 30, 34, 0.12)";
                input.style.boxShadow = "none";
            });
        });

        // Interacción nativa para el responsive toggle si se requiere
        const toggle = document.querySelector(".menu-toggle");
        const sidebar = document.querySelector(".sidebar");
        if(toggle && sidebar) {
            toggle.addEventListener("click", () => {
                sidebar.classList.toggle("active");
            });
        }
    });
</script>
@endsection