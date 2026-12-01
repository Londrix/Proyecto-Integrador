@extends('layouts.app')

@section('title', 'Dashboard | Azzienda')

@section('styles')
{{-- Eliminamos el CSS individual de la vista --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div class="flex min-h-screen bg-white" style="width: 100vw; overflow-x: hidden;">

    <aside class="flex flex-col justify-between p-5 sidebar" 
           style="width: 260px; background-color: var(--color-dark); min-height: 100vh; flex-shrink: 0; transition: all 0.3s ease;">
        <div>
            <h2 class="uppercase tracking-wider mb-6" style="color: var(--color-info); font-size: 1.8rem; font-family: var(--font-titles);">
                Azzienda
            </h2>

            <ul class="flex flex-col gap-3" style="list-style: none; padding: 0;">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold no-underline rounded-lg flex items-center gap-3 w-full" 
                       style="color: var(--color-white); padding: 12px 15px; background-color: rgba(255,255,255,0.08); transition: background 0.2s;">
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
            
            <div class="flex items-center gap-3">
                <button class="menu-toggle btn-custom" style="background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--color-dark); display: none;">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
            
            <a href="{{ route('logout') }}" class="text-sm font-bold no-underline rounded-lg" 
               style="color: var(--color-dark); padding: 8px 16px; border: 1.5px solid var(--color-dark);"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>


        <div class="p-8 w-full mx-auto flex flex-col gap-6" style="max-width: 1100px; margin: 0 auto;">

            @if(session('success'))
                <div class="rounded-xl p-4 font-bold text-sm" style="background-color: #d1e7dd; color: #0f5132; border: 1.5px solid #badbcc;">
                    ✔ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl p-4 font-bold text-sm" style="background-color: #fce8e6; color: #a81c1c; border: 1.5px solid #f5c2c2;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div class="bg-crema rounded-xl p-8 shadow-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 w-full">
                <div class="flex flex-col gap-1">
                    <h2 style="margin: 0; font-size: 1.8rem; color: var(--color-dark); text-transform: none;">
                        Bienvenido, <span style="color: var(--color-dark); font-weight: 700;">{{ auth()->user()->name }}</span>
                    </h2>
                    <p class="text-sm" style="margin: 0; color: var(--color-dark); opacity: 0.75; font-family: var(--font-body);">
                        Administra y organiza tus negocios virtuales de manera guiada.
                    </p>
                </div>

                <a href="{{ route('empresa.index') }}" class="no-underline">
                    <button class="btn-custom font-bold uppercase tracking-wider rounded-lg" 
                            style="background-color: var(--color-accent); color: var(--color-white); padding: 12px 24px; border: none; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer; display: inline-block;">
                        + Crear empresa
                    </button>
                </a>
            </div>


            <div style="margin-top: 15px;">
                <h3 class="mb-4" style="font-size: 1.4rem; color: var(--color-dark); padding-bottom: 8px; border-bottom: 2px solid var(--color-bg-app); text-transform: none;">
                    Tus simulaciones
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 w-full" 
                     style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); margin-top: 20px;">

                    @forelse($empresas ?? [] as $emp)
                        <div class="bg-white rounded-xl p-5 text-center flex flex-col items-center justify-between btn-custom relative" 
                             style="border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 6px rgba(0,0,0,0.02); min-height: 200px; transition: transform 0.2s, box-shadow 0.2s;">
                            
                            <div class="flex flex-col items-center cursor-pointer w-full" onclick="window.location.href='{{ route('dashboard.seleccionar', $emp->id_empresa) }}'">
                                <div class="mb-3" style="width: 55px; height: 55px; border-radius: 12px; background-color: var(--color-info); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-building" style="color: #4ac6d4; font-size: 1.5rem;"></i>
                                </div>
                                
                                <span class="font-bold text-base mb-1" style="color: var(--color-dark); font-family: var(--font-body);">
                                    {{ $emp->nombre }}
                                </span>
                                
                                <span class="text-xs uppercase px-2 py-0.5 rounded font-semibold" style="background-color: var(--color-bg-app); color: var(--color-dark); opacity: 0.8;">
                                    {{ $emp->giro }}
                                </span>
                                
                                <small class="text-muted italic" style="font-size: 0.8rem; margin-top: 10px; color: var(--color-accent); font-weight: 600;">
                                    Ver resumen ejecutivo ➡
                                </small>
                            </div>

                            <form action="{{ route('dashboard.empresa.destroy', $emp->id_empresa) }}" method="POST" 
                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta simulación y todos sus datos?')" 
                                  style="margin-top: 12px; border-top: 1px solid rgba(39, 30, 34, 0.05); width: 100%; padding-top: 8px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #a81c1c; font-size: 0.75rem; cursor: pointer; opacity: 0.7;">
                                    <i class="fa-solid fa-trash-can"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-full p-8 text-center bg-white rounded-xl" style="border: 1px dashed rgba(39, 30, 34, 0.15);">
                            <p class="text-muted" style="margin: 0; font-size: 1rem;">Aún no tienes simulaciones creadas.</p>
                            <a href="{{ route('empresa.index') }}" class="font-bold mt-2 inline-block no-underline" style="color: var(--color-accent);">
                                + Crear tu primera empresa
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </main>

</div>
@endsection

@section('scripts')
<script>
    // Lógica interactiva del botón de menú móvil
    const toggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    if(toggle && sidebar) {
        toggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });
    }
</script>
@endsection