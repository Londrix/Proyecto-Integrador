@extends('layouts.app')

@section('title', 'Crear Empresa | Azzienda')

@section('styles')
{{-- Eliminamos el CSS individual de la vista --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div id="mensaje" class="toast" style="display: none; background-color: var(--color-success); color: var(--color-dark); padding: 12px 24px; border-radius: 8px; position: fixed; top: 20px; right: 20px; font-weight: 700; z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    ✔ Guardado
</div>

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

        <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 550px;">

            <div class="text-center mb-6" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0;">
                    ¿Cuál será el nombre de tu empresa?
                </h3>
            </div>

            <form action="{{ route('empresa.guardar') }}" method="POST" class="flex flex-col gap-5">
                @csrf 

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2" style="color: var(--color-dark);">
                        Escribe aquí el nombre de la empresa
                    </label>
                    <div class="relative w-full">
                        <i class="fa-solid fa-signature absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                        <input type="text" id="empresa" name="empresa" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" 
                               style="padding-left: 45px;" value="{{ old('empresa', session('empresa')) }}" required>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2" style="color: var(--color-dark);">
                        ¿Qué Giro tendrá tu empresa?
                    </label>
                    <div class="relative w-full">
                        <i class="fa-solid fa-briefcase absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark); pointer-events: none;"></i>
                        <select name="giro" id="giro" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" 
                                style="padding-left: 45px; cursor: pointer; -webkit-appearance: none;">
                            <option value="">Selecciona el sector...</option>
                            <option value="Industrial" {{ old('giro') == 'Industrial' ? 'selected' : '' }}>Industrial</option>
                            <option value="Comercial" {{ old('giro') == 'Comercial' ? 'selected' : '' }}>Comercial</option>
                            <option value="Servicios" {{ old('giro') == 'Servicios' ? 'selected' : '' }}>Servicios</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 15px; padding-top: 20px; border-top: 1px solid rgba(39, 30, 34, 0.05);">
                    
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold no-underline rounded-lg text-center btn-custom" 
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

@section('scripts')
<script src="{{ asset('js/empresa.js') }}"></script>
@endsection