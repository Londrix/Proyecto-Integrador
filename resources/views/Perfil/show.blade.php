@extends('layouts.app')

@section('title', 'Mi Perfil | Azzienda')

@section('styles')
{{-- Eliminamos el CSS individual de la vista --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div id="toast"></div>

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
  
            <a href="{{ route('perfil.edit') }}" class="text-sm font-bold no-underline rounded-lg btn-custom text-center" 
            style="color: var(--color-white); background-color: var(--color-accent); padding: 10px 20px; min-width: 110px;">
            Editar Perfil
            </a>  
            <p>-</p>
            <a href="{{ route('logout') }}" class="text-sm font-bold no-underline rounded-lg" 
               style="color: var(--color-dark); padding: 8px 16px; border: 1.5px solid var(--color-dark);"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <div class="p-8 w-full mx-auto flex flex-col gap-6" style="max-width: 900px; margin: 0 auto;">

            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; border-bottom: 1px solid rgba(39, 30, 34, 0.08); padding-bottom: 20px;">
                <div>
                    <h3 style="margin: 0 0 5px 0; font-size: 1.8rem;">Mi perfil</h3>
                    <p class="text-sm" style="margin: 0; color: var(--color-dark); opacity: 0.7; font-family: var(--font-body);">
                        Gestiona tu información personal y preferencias de cuenta
                    </p>
                </div>
                
    
            </div>

            @if(session('success'))
                <div class="text-sm font-semibold rounded-lg" style="color: #1b5e20; padding: 12px 20px; background-color: #e8f5e9; border: 1px solid #c8e6c9;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-crema rounded-xl p-6 shadow-lg flex items-center gap-5 w-full">
                <div style="width: 70px; height: 70px; border-radius: 50%; background-color: var(--color-dark); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-user" style="color: var(--color-info); font-size: 1.8rem;"></i>
                </div>

                <div class="flex flex-col gap-1">
                    <h4 style="margin: 0; font-size: 1.4rem; color: var(--color-dark);">{{ auth()->user()->name }}</h4>
                    <p class="text-sm" style="margin: 0; color: var(--color-dark); opacity: 0.85; font-family: var(--font-body);">{{ auth()->user()->email }}</p>
                    <small class="italic" style="color: var(--color-dark); opacity: 0.6; font-size: 0.8rem;">
                        Miembro desde: {{ auth()->user()->created_at->format('d/m/Y') }}
                    </small>
                </div>
            </div>

            <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                <h4 class="mb-4" style="font-size: 1.3rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app);">
                    Preferencias
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold mb-2" style="opacity: 0.7;">Idioma de la plataforma</label>
                        <select class="w-full p-5 bg-crema rounded-lg input-custom" style="border: 1px solid transparent; cursor: not-allowed; -webkit-appearance: none;" disabled>
                            <option {{ (auth()->user()->language ?? 'es') == 'es' ? 'selected' : '' }}>Español</option>
                            <option {{ (auth()->user()->language ?? '') == 'en' ? 'selected' : '' }}>Inglés</option>
                        </select>
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold mb-2" style="opacity: 0.7;">Moneda por defecto</label>
                        <select class="w-full p-5 bg-crema rounded-lg input-custom" style="border: 1px solid transparent; cursor: not-allowed; -webkit-appearance: none;" disabled>
                            <option {{ (auth()->user()->currency ?? 'mxn') == 'mxn' ? 'selected' : '' }}>MXN - Peso mexicano</option>
                            <option {{ (auth()->user()->currency ?? '') == 'usd' ? 'selected' : '' }}>USD - Dólar americano</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-3" style="margin-top: 20px;">
                    <button class="rounded-lg font-semibold text-sm" 
                            style="padding: 10px 20px; border: 1.5px solid var(--color-dark); background-color: {{ (auth()->user()->theme ?? 'light') == 'light' ? 'var(--color-dark)' : 'transparent' }}; color: {{ (auth()->user()->theme ?? 'light') == 'light' ? 'var(--color-white)' : 'var(--color-dark)' }}; cursor: not-allowed;" disabled>
                        ☀ Claro
                    </button>
                    <button class="rounded-lg font-semibold text-sm" 
                            style="padding: 10px 20px; border: 1.5px solid var(--color-dark); background-color: {{ (auth()->user()->theme ?? '') == 'dark' ? 'var(--color-dark)' : 'transparent' }}; color: {{ (auth()->user()->theme ?? '') == 'dark' ? 'var(--color-white)' : 'var(--color-dark)' }}; cursor: not-allowed;" disabled>
                        🌙 Oscuro
                    </button>
                </div>
            </div>

            <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                <h4 class="mb-4" style="font-size: 1.3rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app);">
                    Seguridad
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                    
                    <div class="flex flex-col justify-between" style="border-right: 1px solid rgba(39, 30, 34, 0.05); padding-right: 15px;">
                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2">Contraseña actual</label>
                            <input type="password" value="********" class="w-full p-5 bg-crema rounded-lg" style="border: none; color: var(--color-dark); opacity: 0.6; cursor: not-allowed;" disabled>
                            <small class="text-muted italic" style="margin-top: 5px; font-size: 0.8rem;">Se recomienda usar una contraseña segura.</small>
                        </div>
                        
                        <button class="text-sm font-bold rounded-lg text-center" 
                                style="color: var(--color-dark); padding: 10px 16px; border: 1.5px solid var(--color-dark); background: transparent; cursor: pointer; width: fit-content; margin-top: 15px; font-family: var(--font-body);"
                                onclick="window.location.href='{{ route('proceso') }}'">
                            Cambiar contraseña
                        </button>
                    </div>

                    <div class="flex flex-col justify-between" style="padding-left: 5px;">
                        <div>
                            <h5 style="color: #a81c1c; font-size: 1.1rem; margin: 0 0 8px 0; font-family: var(--font-body); font-weight: 700;">
                                Eliminar cuenta
                            </h5>
                            <p class="text-sm text-muted" style="margin: 0; line-height: 1.5;">
                                Al eliminar tu cuenta, todos los datos simulados y configuraciones asociadas de Azzienda se borrarán permanentemente.
                            </p>
                        </div>
                        
                        <button class="text-sm font-bold rounded-lg uppercase tracking-wider" 
                                style="background-color: #fce8e6; color: #a81c1c; padding: 12px 20px; border: 1.5px solid #f5c2c2; cursor: pointer; width: fit-content; margin-top: 20px; font-family: var(--font-titles);"
                                onclick="window.location.href='{{ route('proceso') }}'">
                            Eliminar Cuenta
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
function confirmarEliminacion() {
  if(confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')) {
    alert('Funcionalidad en desarrollo');
  }
}
</script>
<script src="{{ asset('js/perfil.js') }}"></script>
@endsection