@extends('layouts.app')

@section('title', 'Azzienda - Simulador de Negocios')

@section('content')
<div class="w-full flex flex-col" style="overflow-x: hidden;">
    <header class="w-full bg-white flex items-center justify-center p-5" style="border-bottom: 1px solid rgba(39, 30, 34, 0.08); position: sticky; top: 0; z-index: 50;">
        <div class="flex items-center justify-between w-full" style="max-width: 1200px;">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo_azzienda.png') }}" alt="Logo Azzienda" style="width: 40px; height: auto;">
                <span class="text-xl font-bold" style="color: var(--color-dark); font-family: var(--font-titles);">Azzienda</span>
            </div>
    </header>

    <section class="w-full relative flex items-center justify-center min-h-screen" 
             style="background-image: url('{{ asset('images/hero-image.jpg') }}'); background-size: cover; background-position: center;">
        
        <div class="absolute w-full min-h-screen" style="background-color: rgba(39, 30, 34, 0.65); top:0; left:0;"></div>
        
        <div class="relative text-center p-5 flex flex-col items-center" style="max-width: 800px; z-index: 10;">
            <h1 class="text-xl font-bold uppercase tracking-wider" style="color: var(--color-info); font-size: 3.5rem; line-height: 1.1; margin-bottom: 20px;">
                Convierte tus ideas en negocios reales
            </h1>
            <p class="text-lg font-semibold" style="color: var(--color-white); font-family: var(--font-body); font-size: 1.5rem; opacity: 0.9;">
                Simula, decide y crece sin arriesgar dinero.
            </p>
        </div>
    </section>


    <section class="w-full flex items-center justify-center p-8 bg-white" style="padding-top: 80px; padding-bottom: 80px;">
        <div class="bg-crema rounded-xl p-8 shadow-lg text-center w-full flex flex-col items-center" style="max-width: 900px;">
            <h2 class="mb-4">¿Quiénes somos?</h2>
            
            <p class="text-lg mb-6" style="max-width: 700px; font-family: var(--font-body); color: var(--color-dark); line-height: 1.7;">
                Azzienda es un simulador interactivo que te enseña a tomar decisiones reales. 
                Analiza costos de forma guiada, ajusta variables de precios y descubre la rentabilidad real de tu próximo proyecto antes de gastar un solo centavo.
            </p>

            <div class="flex items-center justify-center gap-4 w-full">
                <a href="{{ route('login') }}" class="btn-custom p-5 rounded-lg font-bold uppercase tracking-wider no-underline" 
                   style="background-color: var(--color-success); color: var(--color-dark); min-width: 180px; font-family: var(--font-titles);">
                    Iniciar Sesión
                </a>
                <a href="{{ route('registro') }}" class="p-5 rounded-lg font-bold uppercase tracking-wider no-underline" 
                   style="border: 2px solid var(--color-dark); color: var(--color-dark); min-width: 180px; font-family: var(--font-titles);">
                    Registrarse
                </a>
            </div>
        </div>
    </section>


    <section class="w-full flex items-center justify-center p-8 bg-white" style="padding-bottom: 100px;">
        <div class="w-full text-center flex flex-col items-center" style="max-width: 1200px;">
            
            <h3 class="mb-6" style="font-size: 2.2rem; max-width: 600px;">Todo lo que necesitas para entender tu negocio</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                
                <div class="rounded-lg p-8 flex flex-col justify-center text-center" style="background-color: var(--color-info); border: 1px solid rgba(162, 235, 243, 0.5);">
                    <span style="font-size: 2.5rem; margin-bottom: 15px;">📊</span>
                    <p class="font-semibold text-base" style="font-family: var(--font-body); color: var(--color-dark); line-height: 1.6;">
                        Proyecta tus ganancias y visualiza el retorno real antes del primer gasto operativo.
                    </p>
                </div>

                <div class="bg-crema rounded-lg p-8 flex flex-col justify-center text-center" style="border: 1px solid rgba(39, 30, 34, 0.05);">
                    <span style="font-size: 2.5rem; margin-bottom: 15px;">🧠</span>
                    <p class="font-semibold text-base" style="font-family: var(--font-body); color: var(--color-dark); line-height: 1.6;">
                        Entiende de manera directa cómo cada decisión de precio afecta el destino financiero de tu empresa.
                    </p>
                </div>

                <div class="rounded-lg p-8 flex flex-col justify-center text-center" style="background-color: var(--color-info); border: 1px solid rgba(162, 235, 243, 0.5);">
                    <span style="font-size: 2.5rem; margin-bottom: 15px;">🎯</span>
                    <p class="font-semibold text-base" style="font-family: var(--font-body); color: var(--color-dark); line-height: 1.6;">
                        Mejora tu estrategia corporativa basándote en datos reales y precisos, no en simples suposiciones.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <footer class="w-full flex justify-center p-8" style="background-color: var(--color-dark); color: var(--color-white); padding-top: 50px; padding-bottom: 50px;">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full" style="max-width: 1200px; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); text-align: left;">
            
            <div class="flex flex-col gap-3">
                <h4 style="color: var(--color-accent); font-size: 1.4rem; margin-bottom: 5px;">Azzienda</h4>
                <a href="{{ url('terminos') }}" class="text-sm no-underline" style="color: rgba(255,255,255,0.75);">Términos y condiciones</a>
                <a href="{{ url('preguntas-frecuentes') }}" class="text-sm no-underline" style="color: rgba(255,255,255,0.75);">Preguntas frecuentes</a>
            </div>

            <div class="flex flex-col gap-3">
                <h4 style="color: var(--color-accent); font-size: 1.4rem; margin-bottom: 5px;">Contacto</h4>
                <p class="text-sm" style="color: rgba(255,255,255,0.75); margin: 0;">soporte@azzienda.com</p>
            </div>

            <div class="flex items-end justify-start sm:justify-end">
                <p class="text-sm" style="color: rgba(255,255,255,0.4); margin: 0; font-family: var(--font-body);">
                    2026 © Todos los derechos reservados.
                </p>
            </div>

        </div>
    </footer>

</div>
@endsection