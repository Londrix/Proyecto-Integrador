@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')

<div class="main-container">

    <div class="logo-container">
        <img src="{{ asset('images/logo_azzienda.png') }}" alt="Logo">
        <h2>Azzienda</h2>
    </div>

    <div class="welcome">
        <h3>¡Bienvenido al simulador de negocios!</h3>
    </div>

    <div class="login-container">

        <div class="form-title">
            <h4>Ingresa tus datos para iniciar sesión</h4>
        </div>

        <form method="POST" action="{{ route('iniciar-sesion') }}" class="login-form" autocomplete="on">
            @csrf

            <label for="email">Correo electrónico</label>
            <input type="text" id="email" name="email" required>

            <label>Contraseña</label>

            <div class="password-wrapper">

                <input type="password" name="password" id="password" required>

                <!-- Mostrar -->
                <img src="{{ asset('icons/eye-solid-full.svg') }}"
                     id="eyeOpen"
                     class="toggle-password"
                     alt="Mostrar contraseña"
                     tabindex="0">

                <!-- Ocultar -->
                <img src="{{ asset('icons/eye-slash-solid-full.svg') }}"
                     id="eyeClose"
                     class="toggle-password"
                     alt="Ocultar contraseña"
                     tabindex="0"
                     style="display:none;">

            </div>

            <a href="{{ url('forgot-password') }}">
                ¿Olvidaste tu contraseña?
            </a>

            <p>
                ¿No tienes cuenta?
                <a href="{{ route('registro') }}">Crea una</a>
            </p>

            <button type="submit">
                Iniciar sesión
            </button>

            @if(session('error'))
                <p class="error">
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