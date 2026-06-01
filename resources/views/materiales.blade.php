@extends('layouts.app')

@section('title', 'Materia Prima e Insumos | Azzienda')

@section('styles')
{{-- Eliminamos las dependencias viejas de CSS externo --}}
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

        <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 950px;">

            <div class="flex items-center gap-3 mb-4" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <span style="font-size: 2rem;">🍎</span>
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0;">
                    Materia prima e insumos del negocio
                </h3>
            </div>

            <div class="rounded-lg p-4 mb-5" style="background-color: var(--color-info); border-left: 5px solid #A2EBF3; font-family: var(--font-body); color: var(--color-dark); font-size: 0.95rem; font-weight: 600;">
                💡 Agrega los materiales necesarios. Recuerda cuidar que el costo total no exceda tu capital inicial disponible.
            </div>

            @if(session('error'))
                <div class="text-sm font-semibold rounded-lg mb-4" style="background-color: #fce8e6; color: #a81c1c; padding: 15px; border: 1px solid #f5c2c2;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('materiales.guardar') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div style="width: 100%; overflow-x: auto; background-color: var(--color-white); border-radius: 12px; border: 1px solid rgba(39, 30, 34, 0.08); padding: 10px;">
                    <table style="width: 100%; border-collapse: separate; border-spacing: 0 8px;">
                        <thead>
                            <tr style="font-family: var(--font-titles); text-transform: uppercase; font-size: 0.9rem; color: var(--color-dark); letter-spacing: 0.5px;">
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
                        + Agregar material
                    </button>
                </div>

                <div style="display: flex; justify-content: flex-end; width: 100%; margin-top: 5px;">
                    <div style="background-color: var(--color-dark); color: var(--color-white); padding: 15px 30px; border-radius: 12px; font-family: var(--font-titles); font-size: 1.3rem; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        Total inversión materiales: <span style="color: var(--color-accent); font-weight: 700;">$<span id="totalGeneral">0.00</span></span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 15px; padding-top: 20px; border-top: 1px solid rgba(39, 30, 34, 0.05);">
                    <a href="{{ route('recursos.index') }}" class="text-sm font-bold no-underline rounded-lg text-center btn-custom" 
                       style="color: var(--color-dark); padding: 10px 20px; border: 1.5px solid var(--color-dark); display: inline-block; min-width: 110px;">
                        ⬅ Anterior
                    </a>
                    
                    <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider" 
                            style="background-color: var(--color-success); color: var(--color-dark); padding: 11px 24px; border: none; min-width: 180px; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer;">
                        Guardar y Siguiente ➡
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

    // Inyecta las filas usando tus clases de inputs estandarizados inline
    function agregarFila() {
        const tbody = document.getElementById('tbody');
        const fila = document.createElement('tr');
        fila.id = `fila-${contadorFilas}`;
        fila.style.backgroundColor = "rgba(239, 247, 229, 0.3)"; /* Efecto fila cebra sutil */

        fila.innerHTML = `
            <td style="padding: 8px 5px;">
                <input type="text" name="materiales[${contadorFilas}][nombre]" placeholder="Ej: Harina" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white);">
            </td>
            <td style="padding: 8px 5px;">
                <select name="materiales[${contadorFilas}][tipo]" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); cursor: pointer;">
                    <option value="Directo">Materia Prima Directa</option>
                    <option value="Indirectos">Insumo Indirecto</option>
                    <option value="Utensilio">Utensilio / Herramienta</option>
                </select>
            </td>
            <td style="padding: 8px 5px;">
                <input type="number" name="materiales[${contadorFilas}][cantidad]" step="0.01" min="0.01" placeholder="0" class="w-full input-cantidad input-custom" oninput="calcularCostoFila(${contadorFilas})" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); text-align: center;">
            </td>
            <td style="padding: 8px 5px;">
                <input type="text" name="materiales[${contadorFilas}][unidad_medida]" placeholder="Ej: Kg" class="w-full input-custom" required style="padding: 10px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white); text-align: center;">
            </td>
            <td style="padding: 8px 5px; position: relative;">
                <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: bold; opacity: 0.4;">$</span>
                <input type="number" name="materiales[${contadorFilas}][precio]" step="0.01" min="0.00" placeholder="0.00" class="w-full input-precio input-custom" oninput="calcularCostoFila(${contadorFilas})" required style="padding: 10px 10px 10px 25px; border: 1.5px solid rgba(39, 30, 34, 0.1); border-radius: 8px; font-size: 0.95rem; background: var(--color-white);">
            </td>
            <td style="padding: 8px 10px; font-family: var(--font-body); font-weight: 700; color: var(--color-dark); font-size: 1rem;">
                $<span id="costoTotalFila-${contadorFilas}" class="costo-total-fila">0.00</span>
            </td>
            <td style="padding: 8px 5px; text-align: center;">
                <button type="button" onclick="eliminarFila(${contadorFilas})" style="background: #fce8e6; color: #a81c1c; border: 1px solid #f5c2c2; padding: 10px 14px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease;">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;

        tbody.appendChild(fila);
        
        // Simular enfoque activo dinámico en los nuevos elementos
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
    }

    document.addEventListener('DOMContentLoaded', function() {
        agregarFila();
    });
</script>
@endsection