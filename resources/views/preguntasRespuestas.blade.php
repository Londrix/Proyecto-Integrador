@extends('layouts.app')

@section('title', 'Preguntas Frecuentes')

@section('content')
<!-- Contenedor maestro centrado (Flexbox, fondo limpio) -->
<div class="flex flex-col items-center justify-center min-h-screen bg-white p-5">

    <!-- HEADER: Distribución perfecta entre Título y Botón Volver -->
    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; max-width: 750px; margin-bottom: 20px;">
        
        <div style="display: flex; align-items: center; gap: 12px;">
            <h2 style="margin: 0;">Preguntas frecuentes</h2>
        </div>
        
        <a href="{{ url()->previous() }}" 
        style="display: inline-block; text-align: center; font-size: 0.875rem; font-weight: 700; text-decoration: none; border-radius: 8px; color: var(--color-dark); padding: 10px 24px; border: 1.5px solid var(--color-dark); min-width: 90px; background-color: transparent;">
            Volver
        </a>

    </div>
    <!-- CARD PRINCIPAL (Fondo crema, bordes redondeados, sombra) -->
    <div class="bg-crema rounded-xl p-8 shadow-lg w-full mb-6" style="max-width: 750px;">
        
        <!-- BARRA DE BÚSQUEDA (Estilo "Tailwind" reciclado) -->
        <div class="relative w-full mb-6">
            <input type="text" id="faqSearch" placeholder="Busca una pregunta..." class="w-full p-5 border-transparent bg-white rounded-lg input-custom" style="padding-right: 50px;">
            <button class="absolute btn-custom" style="right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 1.2rem; cursor: pointer;">
                🔍
            </button>
        </div>

        <!-- CONTENEDOR DE LAS PREGUNTAS (Estructura idéntica a Términos) -->
        <div class="flex flex-col gap-3">
            
            <!-- ITEM 1 (Inicia abierto/active) -->
            <div class="faq-item active bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="faq-question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg" style="color: var(--color-accent);">💡</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">¿Qué es Azziennda y para qué sirve?</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="faq-answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: block;">
                    Azziennda es una herramienta educativa que te permite simular la gestión y toma de decisiones de un negocio de manera guiada, similar a una hoja de cálculo optimizada para tu aprendizaje.
                </div>
            </div>

            <!-- ITEM 2 -->
            <div class="faq-item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="faq-question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg" style="color: var(--color-accent);">🚀</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">¿Cómo puedo comenzar a usarlo?</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="faq-answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Regístrate en la plataforma y sigue el flujo inicial del simulador.
                </div>
            </div>

            <!-- ITEM 3 -->
            <div class="faq-item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="faq-question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg" style="color: var(--color-accent);">🛠️</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">¿Cómo puedo calcular el costo de producción de un producto?</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="faq-answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Debes considerar materia prima, mano de obra y costos indirectos dentro de los módulos del sistema.
                </div>
            </div>

            <!-- ITEM 4 -->
            <div class="faq-item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="faq-question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg" style="color: var(--color-accent);">💵</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">¿Qué son los recursos financieros?</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="faq-answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Son los recursos económicos que permiten operar y crecer un negocio, los cuales simularás a lo largo de los bloques.
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // CONTROLADOR DEL ACORDEÓN INTERACTIVO
    document.querySelectorAll(".faq-item").forEach(item => {
        const question = item.querySelector(".faq-question");
        const answer = item.querySelector(".faq-answer");
        const toggleIcon = item.querySelector(".toggle");

        question.addEventListener("click", () => {
            const isOpen = item.classList.toggle("active");
            
            // Renderizado interactivo usando variables de la paleta
            answer.style.display = isOpen ? "block" : "none";
            toggleIcon.textContent = isOpen ? "−" : "+";
            toggleIcon.style.transform = isOpen ? "rotate(180deg)" : "rotate(0deg)";
            item.style.backgroundColor = isOpen ? "var(--color-info)" : "var(--color-white)";
        });
    });

    // BUSCADOR EN TIEMPO REAL (Filtro interactivo básico)
    const searchInput = document.getElementById("faqSearch");
    searchInput.addEventListener("input", function() {
        const filter = searchInput.value.toLowerCase();
        document.querySelectorAll(".faq-item").forEach(item => {
            const text = item.querySelector(".faq-question p").textContent.toLowerCase();
            if (text.includes(filter)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        });
    });
</script>
@endsection