@extends('layouts.app')

@section('title', 'Registro')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')

<div id="mensaje" class="toast"></div>

<div class="flex flex-col items-center justify-center min-h-screen bg-white p-5">

    <div class="flex items-center gap-3 mb-2">
        <h2>Azzienda</h2>
    </div>

    <div class="text-center mb-5">
        <h3 class="text-lg font-semibold" style="color: var(--color-accent); font-family: var(--font-body); text-transform: none;">
            Regístrate
        </h3>
    </div>

    <div class="bg-crema rounded-xl p-8 shadow-lg w-full" style="max-width: 600px;">

        <form method="POST" action="{{ route('validar-registro') }}">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2">Nombre</label>
                    <div class="relative w-full">
                        <i class="fa fa-user absolute" style="left: 14px; top: 50%; transform: translateY(-50%); opacity: 0.5;"></i>
                        <input type="text" name="name" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 42px;" required>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2">Correo Electrónico</label>
                    <div class="relative w-full">
                        <i class="fa fa-envelope absolute" style="left: 14px; top: 50%; transform: translateY(-50%); opacity: 0.5;"></i>
                        <input type="email" name="email" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 42px;" autocomplete="off" required>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2">Contraseña</label>
                    <div class="relative w-full">
                        <i class="fa fa-lock absolute" style="left: 14px; top: 50%; transform: translateY(-50%); opacity: 0.5;"></i>
                        <input type="password" name="password" id="password" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 42px;" required>
                        <i class="fa fa-eye absolute" onclick="togglePass('password', this)" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; opacity: 0.6;"></i>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-semibold mb-2">Confirmar Contraseña</label>
                    <div class="relative w-full">
                        <i class="fa fa-lock absolute" style="left: 14px; top: 50%; transform: translateY(-50%); opacity: 0.5;"></i>
                        <input type="password" name="password_confirmation" id="confirm" class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-left: 42px;" required>
                        <i class="fa fa-eye absolute" onclick="togglePass('confirm', this)" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; opacity: 0.6;"></i>
                    </div>
                </div>

            </div>

            <p class="text-sm italic" style="color: var(--color-dark); opacity: 0.7; margin-bottom: 20px;">
                * Campos obligatorios
            </p>

            <button type="submit" class="w-full bg-verde btn-custom p-5 rounded-lg font-bold uppercase tracking-wider mb-5" style="font-family: var(--font-titles); font-size: 1.2rem; color: var(--color-dark);">
                Crear cuenta
            </button>

            <div class="text-center flex flex-col gap-3">
                <p class="text-sm" style="margin: 0;">
                    Al registrarte, aceptas los
                    <a href="{{ url('/terminos') }}" style="color: var(--color-dark); font-weight: 700; text-decoration: underline;">
                        Términos y Condiciones
                    </a>
                </p>

                <p class="text-sm" style="margin: 0;">
                    ¿Ya tienes una cuenta?
                    <a href="{{ route('login') }}" style="color: var(--color-accent); font-weight: 700; text-decoration: none;">
                        Inicia sesión
                    </a>
                </p>
            </div>

        </form>

    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/registro.js') }}"></script>
@endsection