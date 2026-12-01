@extends('layouts.app')

@section('title', 'Materia Prima e Insumos | Azzienda')

@section('styles')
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


    <main class="flex flex-col items-center justify-center w-full p-5" style="background-color: var(--color-white);">

        <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 1000px;">

            <!-- Header con Badge de Día -->
            <div class="flex items-center justify-between mb-4" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <div class="flex items-center gap-3">
                    <span style="font-size: 2rem;">🍎</span>
                    <div>
                        <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0;">
                            Materia prima e insumos del negocio
                        </h3>
                        <p class="text-xs text-muted" style="margin: 0; font-family: var(--font-body);">
                            Abastecimiento de recursos operativos para la jornada.
                        </p>
                    </div>
                </div>

                <span class="px-4 py-2 rounded-xl text-sm font-bold uppercase tracking-wider" 
                      style="background-color: var(--color-dark); color: var(--color-white); font-family: var(--font-titles); letter-spacing: 1px;">
                    🗓️ DÍA {{ $diaActual ?? 1 }}
                </span>
            </div>

            <!-- Banner Financiero Informativo de Presupuesto -->
            <div class="rounded-xl p-5 mb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4" 
                 style="background-color: #e8f7fa; border-left: 6px solid #18d2e3; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                <div>
                    <h5 class="font-bold text-sm" style="margin: 0 0 4px 0; color: var(--color-dark);">
                        Presupuesto disponible para compras hoy:
                    </h5>
                    <p class="text-xs" style="margin: 0; color: var(--color-dark); opacity: 0.75;">
                        @if(($diaActual ?? 1) > 1)
                            Reinversión acumulada: Capital sobrante previo (${{ number_format($capitalSobranteAnterior ?? 0, 2) }}) + Ganancias del día anterior (${{ number_format($gananciaAnterior ?? 0, 2) }}).
                        @else
                            Monto inicial asignado para el arranque de operaciones.
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-2xl" style="color: #0d828f; font-family: var(--font-titles);">
                        ${{ number_format($capitalDisponible ?? 0, 2) }} <small style="font-size: 0.9rem;">MXN</small>
                    </span>
                    <input type="hidden" id="js_presupuesto_disponible" value="{{ $capitalDisponible ?? 0 }}">
                </div>
            </div>

            @if(session('success'))
                <div class="text-sm font-semibold rounded-lg mb-4" style="background-color: #d1e7dd; color: #0f5132; padding: 15px; border: 1px solid #badbcc;">
                    ✔ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="text-sm font-semibold rounded-lg mb-4" style="background-color: #fce8e6; color: #a81c1c; padding: 15px; border: 1px solid #f5c2c2;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div id="alertaExcesoPresupuesto" class="text-sm font-semibold rounded-lg mb-4" style="display: none; background-color: #fce8e6; color: #a81c1c; padding: 15px; border: 1.5px solid #f5c2c2;">
                ⚠️ Has superado tu capital disponible. Ajusta las cantidades o precios de compra para poder continuar.
            </div>

            <!-- SECCIÓN 1: INVENTARIO HEREDADO Y ACTIVOS PREVIOS (Si existen del día anterior) -->
            @if(isset($materialesHeredados) && $materialesHeredados->count() > 0)
                <div class="mb-6 p-5 rounded-xl bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 2px 6px rgba(0,0,0,0.01);">
                    <div class="flex items-center justify-between mb-3">
                        <h4 style="font-size: 1.1rem; color: var(--color-dark); margin: 0; font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-boxes-packing mr-2" style="color: #4ac6d4;"></i> Inventario y Activos Heredados (Costo $0 de Recompra)
                        </h4>
                        <span class="text-xs px-2.5 py-1 rounded font-bold uppercase" style="background-color: rgba(74, 198, 212, 0.12); color: #0d828f;">
                            Ya Pagados
                        </span>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                            <thead>
                                <tr style="background-color: var(--color-bg-app); opacity: 0.8; font-family: var(--font-titles); text-transform: uppercase; font-size: 0.75rem;">
                                    <th style="padding: 8px 12px; text-align: left;">Elemento</th>
                                    <th style="padding: 8px 12px; text-align: left;">Clasificación</th>
                                    <th style="padding: 8px 12px; text-align: center;">Stock Disponible</th>
                                    <th style="padding: 8px 12px; text-align: center;">Vida Útil / Estado</th>
                                    <th style="padding: 8px 12px; text-align: right;">Costo para Hoy</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($materialesHeredados as $mh)
                                    <tr style="border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                                        <td style="padding: 10px 12px; font-weight: 600; color: var(--color-dark);">{{ $mh->nombre }}</td>
                                        <td style="padding: 10px 12px; color: var(--color-dark); opacity: 0.8;">{{ $mh->tipo }}</td>
                                        <td style="padding: 10px 12px; text-align: center;">{{ $mh->cantidad_disponible > 0 ? $mh->cantidad_disponible : $mh->cantidad }} {{ $mh->unidad_medida }}</td>
                                        <td style="padding: 10px 12px; text-align: center;">
                                            @if($mh->tipo === 'Utensilio')
                                                <span class="text-xs font-bold px-2 py-0.5 rounded" style="background-color: #e9ecef; color: #495057;">
                                                    {{ $mh->vida_util_restante !== null ? $mh->vida_util_restante . ' ciclos restantes' : 'Activo operativo' }}
                                                </span>
                                            @else
                                                <span class="text-xs font-bold px-2 py-0.5 rounded" style="background-color: #d1e7dd; color: #0f5132;">
                                                    Remanente en bodega
                                                </span>
                                            @endif
                                        </td>
                                        <td style="padding: 10px 12px; text-align: right; font-weight: 700; color: #0f5132;">$0.00 MXN</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- SECCIÓN 2: FORMULARIO DE NUEVAS COMPRAS -->
            <form id="formMateriales" action="{{ route('materiales.guardar') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="flex items-center justify-between mt-2">
                    <h4 style="font-size: 1.1rem; color: var(--color-dark); margin: 0; font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-cart-shopping mr-2" style="color: var(--color-accent);"></i> Nuevas Compras para el Día {{ $diaActual ?? 1 }}
                    </h4>
                    <small class="text-muted italic" style="font-size: 0.8rem;">
                        Agrega solo los insumos adicionales que requieras comprar hoy.
                    </small>
                </div>

                <div style="width: 100%; overflow-x: auto; background-color: var(--color-white); border-radius: 12px; border: 1px solid rgba(39, 30, 34, 0.08); padding: 10px;">
                    <table style="width: 100%; border-collapse: separate; border-spacing: 0 8px;">
                        <thead>
                            <tr style="font-family: var(--font-titles); text-transform: uppercase; font-size: 0.85rem; color: var(--color-dark); letter-spacing: 0.5px;">
                                <th style="padding: 10px; text-align: left;">Nombre</th>
                                <th style="padding: 10px; text-align: left; width: 220px;">Tipo de Material</th>
                                <th style="padding: 10px; text-align: left; width: 100px;">Cantidad</th>
                                <th style="padding: 10px; text-align: left; width: 110px;">U. Medida</th>
                                <th style="padding: 10px; text-align: left; width: 120px;">P. Unitario</th>
                                <th style="padding: 10px; text-align: left; width: 110px;">Total</th>
                                <th style="padding: 10px; width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                        </tbody>
                    </table>

                    <button type="button" class="btn-custom text-sm font-bold rounded-lg mb-2" 
                            style="background-color: transparent; border: 2px dashed var(--color-accent); color: var(--color-dark); padding: 10px 20px; cursor: pointer; display: inline-block; width: 100%; text-align: center; font-family: var(--font-body);" 
                            onclick="agregarFila()">
                        + Agregar nueva compra
                    </button>
                </div>

                <div style="display: flex; justify-content: flex-end; width: 100%; margin-top: 5px;">
                    <div style="background-color: var(--color-dark); color: var(--color-white); padding: 15px 30px; border-radius: 12px; font-family: var(--font-titles); font-size: 1.3rem; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        Total compras de hoy: <span style="color: var(--color-accent); font-weight: 700;">$<span id="totalGeneral">0.00</span></span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 15px; padding-top: 20px; border-top: 1px solid rgba(39, 30, 34, 0.05);">
                    <a href="{{ route('recursos.index') }}" class="text-sm font-bold no-underline rounded-lg text-center btn-custom" 
                       style="color: var(--color-dark); padding: 10px 20px; border: 1.5px solid var(--color-dark); display: inline-block; min-width: 110px;">
                        ⬅ Anterior
                    </a>
                    
                    <button type="submit" id="btnSubmitMateriales" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider" 
                            style="background-color: var(--color-success); color: var(--color-dark); padding: 11px 24px; border: none; min-width: 180px; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer;">
                        Guardar y Continuar ➡
                    </button>
                </div>
            </form>

        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
    let contadorFilas = 0;
    const presupuestoDisponible = parseFloat(document.getElementById('js_presupuesto_disponible').value) || 0;

    function agregarFila(nombre = '', tipo = 'Directo', cantidad = '', unidad = '', precio = '') {
        const tbody = document.getElementById('tbody');
        const fila = document.createElement('tr');
        fila.id = `fila-${contadorFilas}`;
        fila.style.backgroundColor = "rgba(239, 247, 229, 0.3)";

        const cantNum = parseFloat(cantidad) || 0;
        const precNum = parseFloat(precio) || 0;
        const subtotal = (cantNum * precNum).toFixed(2);

        fila.innerHTML = `
            <td style="padding: 8px 5px;">
                <input type="text" name="materiales[${contadorFilas}][nombre]" value="${nombre}" placeholder="Ej: Harina" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white);">
            </td>
            <td style="padding: 8px 5px;">
                <select name="materiales[${contadorFilas}][tipo]" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); cursor: pointer;">
                    <option value="Directo" ${tipo === 'Directo' ? 'selected' : ''}>Materia Prima Directa</option>
                    <option value="Indirectos" ${tipo === 'Indirectos' ? 'selected' : ''}>Insumo Indirecto</option>
                    <option value="Utensilio" ${tipo === 'Utensilio' ? 'selected' : ''}>Utensilio / Herramienta</option>
                </select>
            </td>
            <td style="padding: 8px 5px;">
                <input type="number" name="materiales[${contadorFilas}][cantidad]" step="0.01" min="0.01" value="${cantidad}" placeholder="0" class="w-full input-cantidad input-custom" oninput="calcularCostoFila(${contadorFilas})" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); text-align: center;">
            </td>
            <td style="padding: 8px 5px;">
                <input type="text" name="materiales[${contadorFilas}][unidad_medida]" value="${unidad}" placeholder="Ej: Kg" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); text-align: center;">
            </td>
            <td style="padding: 8px 5px; position: relative;">
                <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: bold; opacity: 0.4;">$</span>
                <input type="number" name="materiales[${contadorFilas}][precio]" step="0.01" min="0.00" value="${precio}" placeholder="0.00" class="w-full input-precio input-custom" oninput="calcularCostoFila(${contadorFilas})" required style="padding: 10px 10px 10px 25px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white);">
            </td>
            <td style="padding: 8px 10px; font-family: var(--font-body); font-weight: 700; color: var(--color-dark); font-size: 1rem;">
                $<span id="costoTotalFila-${contadorFilas}" class="costo-total-fila">${subtotal}</span>
            </td>
            <td style="padding: 8px 5px; text-align: center;">
                <button type="button" onclick="eliminarFila(${contadorFilas})" style="background: #fce8e6; color: #a81c1c; border: 1px solid #f5c2c2; padding: 10px 14px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease;">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;

        tbody.appendChild(fila);

        const inputs = fila.querySelectorAll('.input-custom');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.style.outline = "none";
                input.style.borderColor = "var(--color-accent)";
                input.style.boxShadow = "0 0 0 3px rgba(245, 173, 117, 0.2)";
            });
            input.addEventListener('blur', () => {
                input.style.borderColor = "rgba(39, 30, 34, 0.1)";
                input.style.boxShadow = "none";
            });
        });

        contadorFilas++;
    }

    function calcularCostoFila(id) {
        const fila = document.getElementById(`fila-${id}`);
        const cantidad = parseFloat(fila.querySelector('.input-cantidad').value) || 0;
        const precio = parseFloat(fila.querySelector('.input-precio').value) || 0;
        
        const costoTotal = cantidad * precio;
        document.getElementById(`costoTotalFila-${id}`).innerText = costoTotal.toFixed(2);
        
        calcularTotalGeneral();
    }

    function eliminarFila(id) {
        const fila = document.getElementById(`fila-${id}`);
        if (fila) {
            fila.remove();
            calcularTotalGeneral();
        }
    }

    function calcularTotalGeneral() {
        let total = 0;
        const subtotales = document.querySelectorAll('.costo-total-fila');
        subtotales.forEach(span => {
            total += parseFloat(span.innerText) || 0;
        });
        document.getElementById('totalGeneral').innerText = total.toFixed(2);

        // Validación reactiva contra presupuesto
        const alerta = document.getElementById('alertaExcesoPresupuesto');
        const btn = document.getElementById('btnSubmitMateriales');
        if (presupuestoDisponible > 0 && total > presupuestoDisponible) {
            alerta.style.display = 'block';
            btn.style.opacity = '0.5';
            btn.style.cursor = 'not-allowed';
        } else {
            alerta.style.display = 'none';
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const existentes = @json($nuevasComprasExistentes ?? []);
        if (existentes && existentes.length > 0) {
            existentes.forEach(m => {
                agregarFila(m.nombre, m.tipo, m.cantidad, m.unidad_medida, m.precio);
            });
            calcularTotalGeneral();
        } else {
            agregarFila();
        }
    });
</script>
@endsection
