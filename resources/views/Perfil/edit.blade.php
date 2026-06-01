@extends('layouts.app')

@section('title', 'Editar Perfil | Azzienda')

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

        <div class="flex items-center justify-between p-5 w-full" style="border-bottom: 1px solid rgba(39, 30, 34, 0.08); background-color: var(--color-white);">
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

            <div class="bg-crema rounded-xl p-6 shadow-lg flex items-center gap-5 w-full">
                <div style="width: 70px; height: 70px; border-radius: 50%; background-color: var(--color-dark); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-user-pen" style="color: var(--color-info); font-size: 1.8rem;"></i>
                </div>
                <div class="flex flex-col gap-1">
                    <h4 style="margin: 0; font-size: 1.4rem; color: var(--color-dark);">{{ $usuario->name }}</h4>
                    <p class="text-sm" style="margin: 0; color: var(--color-dark); opacity: 0.85; font-family: var(--font-body);">{{ $usuario->email }}</p>
                    <small class="italic" style="color: var(--color-dark); opacity: 0.6; font-size: 0.8rem;">
                        Miembro desde: {{ $usuario->created_at->format('d/m/Y') }}
                    </small>
                </div>
            </div>

            @if(session('success'))
                <div class="text-sm font-semibold rounded-lg" style="color: #1b5e20; padding: 12px 20px; background-color: #e8f5e9; border: 1px solid #c8e6c9;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="text-sm font-semibold rounded-lg" style="color: #a81c1c; padding: 12px 20px; background-color: #ffebee; border: 1px solid #f5c2c2;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('perfil.update') }}" class="flex flex-col gap-6">
                @csrf 
                @method('PUT')

                <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                    <h4 class="mb-4" style="font-size: 1.3rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app);">
                        Información personal
                    </h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="name" class="text-sm font-semibold mb-2">Nombre</label>
                            <input type="text" id="name" name="name" class="w-full p-5 bg-white rounded-lg input-custom" 
                                   style="border: 1.5px solid rgba(39, 30, 34, 0.12);" value="{{ old('name', $usuario->name) }}" required>
                        </div>

                        <div class="flex flex-col">
                            <label for="email" class="text-sm font-semibold mb-2">Correo electrónico</label>
                            <input type="email" id="email" name="email" class="w-full p-5 bg-white rounded-lg input-custom" 
                                   style="border: 1.5px solid rgba(39, 30, 34, 0.12);" value="{{ old('email', $usuario->email) }}" required>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl p-6" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                    <h4 class="mb-4" style="font-size: 1.3rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app);">
                        Preferencias
                    </h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2">Idioma</label>
                            <select name="language" class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); cursor: pointer;">
                                <option value="es" {{ old('language', $usuario->language ?? '') == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="en" {{ old('language', $usuario->language ?? '') == 'en' ? 'selected' : '' }}>English</option>
                            </select>
                        </div>

                        <div class="flex flex-col">
                            <label class="text-sm font-semibold mb-2">Moneda por defecto</label>
                            <select name="currency" class="w-full p-5 bg-white rounded-lg input-custom" style="border: 1.5px solid rgba(39, 30, 34, 0.12); cursor: pointer;">
                                <option value="mxn" {{ old('currency', $usuario->currency ?? 'mxn') == 'mxn' ? 'selected' : '' }}>MXN - Peso mexicano</option>
                                <option value="usd" {{ old('currency', $usuario->currency ?? '') == 'usd' ? 'selected' : '' }}>USD - Dólar americano</option>
                                <option value="eur" {{ old('currency', $usuario->currency ?? '') == 'eur' ? 'selected' : '' }}>EUR - Euro</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3" style="margin-top: 25px;">
                        <span class="text-sm font-semibold" style="opacity: 0.8;">Tema de la aplicación</span>
                        
                        <div class="flex items-center gap-3">
                            <button type="button" id="themeBtnLight" class="rounded-lg font-semibold text-sm" 
                                    style="padding: 10px 20px; border: 1.5px solid var(--color-dark); cursor: pointer; background-color: {{ old('theme', $usuario->theme ?? 'light') == 'light' ? 'var(--color-dark)' : 'transparent' }}; color: {{ old('theme', $usuario->theme ?? 'light') == 'light' ? 'var(--color-white)' : 'var(--color-dark)' }};" 
                                    onclick="cambiarTheme('light')">
                                ☀ Claro
                            </button>
                            <button type="button" id="themeBtnDark" class="rounded-lg font-semibold text-sm" 
                                    style="padding: 10px 20px; border: 1.5px solid var(--color-dark); cursor: pointer; background-color: {{ old('theme', $usuario->theme ?? '') == 'dark' ? 'var(--color-dark)' : 'transparent' }}; color: {{ old('theme', $usuario->theme ?? '') == 'dark' ? 'var(--color-white)' : 'var(--color-dark)' }};" 
                                    onclick="cambiarTheme('dark')">
                                🌙 Oscuro
                            </button>
                        </div>
                        <input type="hidden" name="theme" id="themeInput" value="{{ old('theme', $usuario->theme ?? 'light') }}">
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; background-color: var(--color-bg-app); padding: 20px; border-radius: 12px; margin-top: 10px;">
                    <span class="text-sm italic font-semibold" style="color: var(--color-dark); opacity: 0.8; font-family: var(--font-body);">
                        ⚠ Asegúrate de guardar tus cambios antes de salir.
                    </span>
                    
                    <div class="flex items-center gap-3">
                        <a href="{{ route('perfil.show') }}" class="text-sm font-bold no-underline rounded-lg text-center" 
                           style="color: var(--color-dark); padding: 10px 20px; border: 1.5px solid var(--color-dark); background-color: transparent; min-width: 100px; display: inline-block;">
                            Cancelar
                        </a>
                        <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider" 
                                style="background-color: var(--color-success); color: var(--color-dark); padding: 11px 22px; border: none; min-width: 150px; font-family: var(--font-titles); font-size: 1.1rem;">
                            Guardar Cambios
                        </button>
                    </div>
                </div>

            </form>
            
        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
function cambiarTheme(theme) {
    const btnLight = document.getElementById('themeBtnLight');
    const btnDark = document.getElementById('themeBtnDark');
    const themeInput = document.getElementById('themeInput');
    
    if (theme === 'light') {
        // Activar Claro
        btnLight.style.backgroundColor = "var(--color-dark)";
        btnLight.style.color = "var(--color-white)";
        
        // Desactivar Oscuro
        btnDark.style.backgroundColor = "transparent";
        btnDark.style.color = "var(--color-dark)";
        
        themeInput.value = 'light';
    } else {
        // Activar Oscuro
        btnDark.style.backgroundColor = "var(--color-dark)";
        btnDark.style.color = "var(--color-white)";
        
        // Desactivar Claro
        btnLight.style.backgroundColor = "transparent";
        btnLight.style.color = "var(--color-dark)";
        
        themeInput.value = 'dark';
    }
}
</script>
@endsection