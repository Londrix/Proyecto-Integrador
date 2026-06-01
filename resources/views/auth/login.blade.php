@extends('layouts.app')

@section('title', 'Login')



@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-white p-5">

    <div class="flex items-center gap-3 mb-2">
        <img src="{{ asset('images/logo_azzienda.png') }}" alt="Logo" style="width: 45px; height: auto;">
        <h2>Azzienda</h2>
    </div>

    <div class="text-center mb-5">
        <h3 class="text-lg font-semibold" style="color: var(--color-accent); font-family: var(--font-body); text-transform: none;">
            ¡Bienvenido al simulador de negocios!
        </h3>
    </div>

    <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 420px;">

        <div class="text-center mb-5">
            <h4 class="text-sm font-semibold" style="font-family: var(--font-body); text-transform: none;">
                Ingresa tus datos para iniciar sesión
            </h4>
        </div>

        <form method="POST" action="{{ route('iniciar-sesion') }}" class="flex flex-col" autocomplete="on">
            @csrf

            <label class="text-sm font-semibold mb-2">Correo electrónico</label>
            <input type="text" id="email" name="email" class="w-full p-5 border-transparent bg-white rounded-lg input-custom mb-4" required>

            <label class="text-sm font-semibold mb-2">Contraseña</label>
            
            <div class="relative w-full mb-4">
                <input type="password" name="password" id="password" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-right: 45px;" required>

                <img src="{{ asset('icons/eye-solid-full.svg') }}" 
                     id="eyeOpen" 
                     class="absolute" 
                     alt="Mostrar contraseña" 
                     tabindex="0"
                     style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; width: 20px; height: auto; opacity: 0.6;">
                
                <img src="{{ asset('icons/eye-slash-solid-full.svg') }}" 
                     id="eyeClose" 
                     class="absolute" 
                     alt="Ocultar contraseña" 
                     tabindex="0" 
                     style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; width: 20px; height: auto; opacity: 0.6; display:none;">
            </div>

            <a href="{{ url('forgot-password') }}" class="text-sm font-semibold mb-4 no-underline" style="color: var(--color-dark); width: fit-content;">
                ¿Olvidaste tu contraseña?
            </a>

            <p class="text-sm mb-5">
                ¿No tienes cuenta?
                <a href="{{ route('registro') }}" class="font-bold no-underline" style="color: var(--color-accent);">Crea una</a>
            </p>

            <button type="submit" class="w-full bg-verde btn-custom p-5 rounded-lg font-bold uppercase tracking-wider" style="font-family: var(--font-titles); font-size: 1.2rem; color: var(--color-dark);">
                Iniciar sesión
            </button>

            @if(session('error'))
                <p class="text-sm font-semibold text-center rounded-lg" style="background-color: #fce8e6; color: #a81c1c; padding: 10px; margin-top: 15px; border: 1px solid #f5c2c2;">
                    {{ session('error') }}
                </p>
            @endif
        </form>
    </div>
</div>
@endsection

@section('scripts')

<script>
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClose = document.getElementById('eyeClose');

    function togglePassword() {

        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        eyeOpen.style.display = isHidden ? 'none' : 'block';
        eyeClose.style.display = isHidden ? 'block' : 'none';
    }

    function handleKey(e) {
        if (e.key === "Enter" || e.key === " ") {
            togglePassword();
        }
    }

    eyeOpen.addEventListener('click', togglePassword);
    eyeClose.addEventListener('click', togglePassword);

    eyeOpen.addEventListener('keydown', handleKey);
    eyeClose.addEventListener('keydown', handleKey);

</script>

@endsection