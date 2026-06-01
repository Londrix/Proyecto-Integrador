@extends('layouts.app')

@section('title', 'Definir Oferta | Azzienda')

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

        <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 750px;">

            <div class="mb-6" style="border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 15px;">
                <h3 style="font-size: 1.6rem; color: var(--color-dark); text-transform: none; margin: 0 0 8px 0;">
                    ¿Qué has decidido?
                </h3>
                <p class="text-sm" style="margin: 0; color: var(--color-dark); opacity: 0.8; font-family: var(--font-body); line-height: 1.5;">
                    Ahora que ya exploraste nuestras sugerencias (o tal vez ya tenías algo en mente)... ¡Cuéntanos! ¿Qué idea tienes?
                </p>
            </div>

            <form action="{{ route('oferta.guardar') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="flex flex-col gap-4">
                        
                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2">Tipo de oferta</label>
                            <div class="relative w-full">
                                <i class="fa-solid fa-layer-group absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark); pointer-events: none;"></i>
                                <select name="tipo_oferta" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 45px; cursor: pointer; -webkit-appearance: none;">
                                    <option value="">Selecciona...</option>
                                    <option value="Producto" {{ old('tipo_oferta') == 'Producto' ? 'selected' : '' }}>Producto</option>
                                    <option value="Servicio" {{ old('tipo_oferta') == 'Servicio' ? 'selected' : '' }}>Servicio</option>
                                </select>
                            </div>
                            <p class="text-muted italic" style="font-size: 0.75rem; margin-top: 5px; opacity: 0.6;">
                                (Menú desplegable para elegir producto o servicio)
                            </p>
                        </div>

                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2">Nombre</label>
                            <div class="relative w-full">
                                <i class="fa-solid fa-tag absolute" style="left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; color: var(--color-dark);"></i>
                                <input type="text" name="nombre" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 45px;" value="{{ old('nombre') }}" required>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col">
                        <label class="text-sm font-semibold mb-2">Descripción</label>
                        <div class="relative w-full" style="height: 100%;">
                            <i class="fa-solid fa-align-left absolute" style="left: 15px; top: 22px; opacity: 0.5; color: var(--color-dark); pointer-events: none;"></i>
                            <textarea name="descripcion" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" 
                                      style="padding-left: 45px; min-height: 155px; height: calc(100% - 2px); resize: none; line-height: 1.5;" 
                                      placeholder="Describe brevemente las características principales de tu oferta comercial..." required>{{ old('descripcion') }}</textarea>
                        </div>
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

            @if(session('success'))
                <p class="text-sm font-semibold text-center rounded-lg mb-4" style="background-color: var(--color-success); color: var(--color-dark); padding: 10px; margin-top: 15px;">
                    {{ session('success') }}
                </p>
            @endif

        </div>
    </main>

</div>
@endsection