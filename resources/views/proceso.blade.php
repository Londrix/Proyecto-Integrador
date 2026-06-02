@extends('layouts.app')

@section('title', 'Próximamente')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-white p-5">

    {{-- Card --}}
    <div class="bg-crema rounded-xl p-8 shadow-lg w-full text-center" style="max-width: 420px;">

        <div class="mb-4">
            <h4 class="text-sm font-semibold" style="font-family: var(--font-body); text-transform: none;">
                Esta función no está disponible
            </h4>
        </div>

        <p class="text-sm mb-5" style="font-family: var(--font-body); color: var(--color-dark);">
            Pero <strong style="color: var(--color-accent);">pronto lo estará.</strong><br>
            Estamos trabajando para traerte esta funcionalidad.
        </p>

        <a href="{{ url()->previous() }}"
           class="w-full bg-verde btn-custom p-5 rounded-lg font-bold uppercase tracking-wider flex items-center justify-center gap-2 no-underline"
           style="font-family: var(--font-titles); font-size: 1.2rem; color: var(--color-dark);">
            ← Volver atrás
        </a>

    </div>
</div>
@endsection