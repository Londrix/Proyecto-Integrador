@extends('layouts.app')

@section('title', 'Cálculos de Producto | Azzienda')

@section('styles')
{{-- Eliminamos el CSS individual de la vista --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div class="flex min-h-screen bg-white" style="width: 100vw; overflow-x: hidden;">

    <aside class="flex flex-col justify-between p-5" 
           style="width: 260px; background-color: var(--color-dark); min-height: 100vh; flex-shrink: 0;">
        <div>
            <h2 class="uppercase tracking-wider mb-6" style="color: var(--color-info); font-size: 1.8rem; font-family: var(--font-titles);">
                Azzienda
            </h2>

            <ul class="flex flex-col gap-3" style="list-style: none; padding: 0;">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold no-underline rounded-lg flex items-center gap-3 w-full" 
                       style="color: var(--color-white); padding: 12px 15px; background-color: rgba(255,255,255,0.05); transition: background 0.2s;">
                        <i class="fa-solid fa-house" style="color: var(--color-accent);"></i> Inicio
                    </a>
                </li>
            </ul>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
            <a href="{{ route('perfil.show') }}" class="text-sm font-bold no-underline flex items-center gap-3" 
               style="color: var(--color-accent); font-family: var(--font-body);">
                <i class="fa-solid fa-circle-user" style="font-size: 1.2rem;"></i> Perfil
            </a>
        </div>
    </aside>


    <main class="flex flex-col w-full" style="background-color: var(--color-white);">

        <div class="flex items-center justify-between p-5 w-full" 
             style="border-bottom: 1px solid rgba(39, 30, 34, 0.08); background-color: var(--color-white);">
            <h2 style="font-size: 1.5rem; margin: 0; font-family: var(--font-titles);">Azzienda</h2>
            
            <a href="{{ route('logout') }}" class="text-sm font-bold no-underline rounded-lg" 
               style="color: var(--color-dark); padding: 8px 16px; border: 1.5px solid var(--color-dark);"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <div class="p-8 w-full mx-auto flex flex-col gap-6" style="max-width: 1050px; margin: 0 auto;">

            <div style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0;">
                    💰 Cálculos del producto
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start w-full" style="margin-top: 10px;">

                <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                    <h4 class="mb-4" style="font-size: 1.2rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                        Datos del producto
                    </h4>

                    <form action="{{ route('calculos.producto.guardar') }}" method="POST" class="flex flex-col gap-4">
                        @csrf

                        @if($errors->any())
                            <div class="rounded-lg p-4 bg-red-100 border border-red-300 text-red-700 text-sm">
                                <ul class="list-disc pl-5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2" style="opacity: 0.8;">Costo total de producción de materiales ($)</label>
                            <div class="relative w-full">
                                <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.4; color: var(--color-dark);">$</span>
                                <input type="number" id="js_costo_total" name="costo_total" class="w-full p-5 bg-crema rounded-lg text-muted font-semibold" 
                                       style="border: none; padding-left: 30px; cursor: not-allowed; color: var(--color-dark); opacity: 0.7;" value="{{ $totalMateriales }}" readonly>
                            </div>
                            <small class="italic" style="color: var(--color-dark); opacity: 0.5; display: block; margin-top: 6px; font-size: 0.8rem;">
                                Inversión total en materiales del lote.
                            </small>
                        </div>

                        <div class="flex flex-col">
                            <label for="js_cantidad" class="text-sm font-semibold mb-2">Cantidad de unidades a producir con este lote</label>
                            <div class="relative w-full">
                                <i class="fa-solid fa-boxes-stacked absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                <input type="number" id="js_cantidad" name="cantidad" step="1" min="1" placeholder="Ej: 1 si los materiales son de una sola pieza, o ej. 50 para un lote" class="w-full p-5 bg-white rounded-lg input-custom" 
                                       style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 45px;" value="{{ old('cantidad', 1) }}" oninput="simularProducto()" required>
                            </div>
                            <small class="italic" style="color: var(--color-dark); opacity: 0.5; display: block; margin-top: 4px; font-size: 0.8rem;">
                                Divide el costo total de materiales entre el número de unidades resultantes.
                            </small>
                        </div>

                        <div class="flex flex-col">
                            <label for="js_margen" class="text-sm font-semibold mb-2">Margen de ganancias deseado (%)</label>
                            <div class="relative w-full">
                                <i class="fa-solid fa-percent absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                <input type="number" id="js_margen" name="margen_ganancia" placeholder="Ej: 30" min="0" max="99" step="0.01" class="w-full p-5 bg-white rounded-lg input-custom" 
                                       style="border: 1.5px solid rgba(39, 30, 34, 0.12); padding-left: 45px;" value="{{ old('margen_ganancia', 30) }}" oninput="simularProducto()" required>
                            </div>
                        </div>

                        <div style="margin-top: 15px; padding-top: 20px; border-top: 1px solid rgba(39, 30, 34, 0.05);">
                            <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider w-full text-center" 
                                    style="background-color: var(--color-success); color: var(--color-dark); padding: 12px 24px; border: none; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer;">
                                Finalizar y ver resumen ➡
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-crema rounded-xl p-6 shadow-lg flex flex-col justify-between" style="min-height: 415px;">
                    <div>
                        <h4 class="mb-4" style="font-size: 1.2rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid rgba(39, 30, 34, 0.05); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                            Resultados (Vista Previa)
                        </h4>
                        
                        <p class="text-sm" style="font-family: var(--font-body); color: var(--color-dark); opacity: 0.7; margin-bottom: 25px; line-height: 1.4;">
                            Los siguientes valores se calculan automáticamente simulando el comportamiento de una hoja de cálculo interactiva.
                        </p>
                    </div>

                    <div class="flex flex-col gap-5">
                        
                        <div class="flex items-center justify-between p-4 bg-white rounded-lg" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-calculator" style="color: #4ac6d4; font-size: 1.3rem;"></i>
                                <span class="text-sm font-semibold" style="color: var(--color-dark);">Costo por unidad:</span>
                            </div>
                            <span style="font-size: 1.6rem; color: #18d2e3; font-weight: 700; font-family: var(--font-titles);">
                                $<span id="lbl_costo_unidad">0.00</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-white rounded-lg" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-hand-holding-dollar" style="color: #61b15a; font-size: 1.3rem;"></i>
                                <span class="text-sm font-semibold" style="color: var(--color-dark);">Precio de venta unitario:</span>
                            </div>
                            <span style="font-size: 1.6rem; color: var(--color-success); font-weight: 700; font-family: var(--font-titles);">
                                $<span id="lbl_precio_venta">0.00</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-white rounded-lg" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-chart-line" style="color: #f5ad75; font-size: 1.3rem;"></i>
                                <span class="text-sm font-semibold" style="color: var(--color-dark);">Ingreso total estimado:</span>
                            </div>
                            <span style="font-size: 1.6rem; color: var(--color-accent); font-weight: 700; font-family: var(--font-titles);">
                                $<span id="lbl_ingreso_total">0.00</span>
                            </span>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
    function simularProducto() {
        // Obtenemos los valores de los inputs
        const costoTotal = parseFloat(document.getElementById('js_costo_total').value) || 0;
        const cantidad = parseFloat(document.getElementById('js_cantidad').value) || 0;
        const margen = parseFloat(document.getElementById('js_margen').value) || 0;

        // Evitamos divisiones entre cero si aún no escriben la cantidad
        if (cantidad <= 0) {
            document.getElementById('lbl_costo_unidad').innerText = "0.00";
            document.getElementById('lbl_precio_venta').innerText = "0.00";
            document.getElementById('lbl_ingreso_total').innerText = "0.00";
            return;
        }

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

    // Ejecutar simulación inicial si hay datos cargados por old()
    document.addEventListener("DOMContentLoaded", function() {
        simularProducto();
    });
</script>
@endsection