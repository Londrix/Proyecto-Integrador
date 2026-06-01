@extends('layouts.app')

@section('title', 'Recursos del Servicio | Azzienda')

@section('styles')
{{-- Eliminamos Bootstrap y los estilos individuales --}}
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

        <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 700px;">

            <div class="flex items-center gap-3 mb-4" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <span style="font-size: 2rem;">💼</span>
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0;">
                    Recursos Servicio
                </h3>
            </div>

            <div class="rounded-lg p-4 mb-5" style="background-color: var(--color-info); border-left: 5px solid #A2EBF3; font-family: var(--font-body); color: var(--color-dark); font-size: 0.95rem; font-weight: 600;">
                💡 Registra los recursos necesarios para brindar tu servicio de manera sostenible.
            </div>

            <form action="{{ route('recursos.servicio.guardar') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center" style="padding-bottom: 15px; border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                    <div class="flex items-center gap-3">
                        <span style="font-size: 1.3rem; opacity: 0.7;">💲</span>
                        <div>
                            <h5 class="font-bold" style="margin: 0; font-size: 1rem; color: var(--color-dark); font-family: var(--font-body);">Monto inicial</h5>
                            <small class="text-muted" style="font-size: 0.8rem; opacity: 0.7;">Capital inicial para comenzar</small>
                        </div>
                    </div>
                    <div class="relative w-full">
                        <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-dark); opacity: 0.5;">$</span>
                        <input type="number" step="0.01" name="monto_inicial" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 30px;" placeholder="0.00" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center" style="padding-bottom: 15px; border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                    <div class="flex items-center gap-3">
                        <span style="font-size: 1.3rem; opacity: 0.7;">📈</span>
                        <div>
                            <h5 class="font-bold" style="margin: 0; font-size: 1rem; color: var(--color-dark); font-family: var(--font-body);">Flujo mensual estimado</h5>
                            <small class="text-muted" style="font-size: 0.8rem; opacity: 0.7;">Ingreso aproximado mensual</small>
                        </div>
                    </div>
                    <div class="relative w-full">
                        <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-dark); opacity: 0.5;">$</span>
                        <input type="number" step="0.01" name="flujo_mensual" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 30px;" placeholder="0.00" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center" style="padding-bottom: 15px; border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                    <div class="flex items-center gap-3">
                        <span style="font-size: 1.3rem; opacity: 0.7;">🧾</span>
                        <div>
                            <h5 class="font-bold" style="margin: 0; font-size: 1rem; color: var(--color-dark); font-family: var(--font-body);">Costos fijos</h5>
                            <small class="text-muted" style="font-size: 0.8rem; opacity: 0.7;">Gastos mensuales constantes</small>
                        </div>
                    </div>
                    <div class="relative w-full">
                        <span class="absolute font-bold" style="left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-dark); opacity: 0.5;">$</span>
                        <input type="number" step="0.01" name="costos_fijos" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 30px;" placeholder="0.00" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center" style="padding-bottom: 10px;">
                    <div class="flex items-center gap-3">
                        <span style="font-size: 1.3rem; opacity: 0.7;">❓</span>
                        <h5 class="font-bold" style="margin: 0; font-size: 1rem; color: var(--color-dark); font-family: var(--font-body);">¿Requiere materiales?</h5>
                    </div>
                    
                    <div class="flex items-center gap-5">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="requiere_materiales" value="1" id="si_mat" style="width: 18px; height: 18px; cursor: pointer; accent-color: var(--color-accent);">
                            <label for="si_mat" class="text-sm font-semibold" style="cursor: pointer; color: var(--color-dark);">Sí requiere</label>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="radio" name="requiere_materiales" value="0" id="no_mat" style="width: 18px; height: 18px; cursor: pointer; accent-color: var(--color-accent);" checked>
                            <label for="no_mat" class="text-sm font-semibold" style="cursor: pointer; color: var(--color-dark);">No requiere</label>
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 15px; padding-top: 20px; border-top: 1px solid rgba(39, 30, 34, 0.05);">
                    
                    <a href="{{ route('oferta.index') }}" class="text-sm font-bold no-underline rounded-lg text-center btn-custom" 
                       style="color: var(--color-dark); padding: 10px 20px; border: 1.5px solid var(--color-dark); display: inline-block; min-width: 110px;">
                        ⬅ Anterior
                    </a>
                    
                    <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider" 
                            style="background-color: var(--color-success); color: var(--color-dark); padding: 11px 24px; border: none; min-width: 130px; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer;">
                        Siguiente ➡
                    </button>
                </div>

            </form> 
        </div>
    </main>

</div>
@endsection