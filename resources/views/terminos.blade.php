@extends('layouts.app')

@section('title', 'Términos y Condiciones')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-white p-5">

    <div class="flex items-center gap-3 mb-4">
        <h2>Términos y condiciones</h2>
    </div>

    <div class="bg-crema rounded-xl p-8 shadow-lg w-full mb-6" style="max-width: 750px;">
        
        <p class="text-sm mb-6 font-semibold" style="line-height: 1.6; color: var(--color-dark); font-family: var(--font-body);">
            Bienvenido a nuestro simulador. Antes de comenzar, es importante que leas y aceptes nuestros términos y condiciones. Al utilizar nuestro sistema, aceptas los siguientes términos:
        </p>

        <div class="flex flex-col gap-3 mb-6">
            
            <div class="item active bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">💻</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Uso del sistema</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: block;">
                    El usuario acepta utilizar esta plataforma únicamente para las funciones autorizadas dentro del sistema, incluyendo la gestión de productos, proveedores, inventario y demás módulos disponibles. El acceso a cada pantalla dependerá de los permisos asignados por el administrador.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🔐</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Acceso mediante autenticación</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    El sistema utiliza controladores de autenticación para validar la identidad de los usuarios. Las credenciales serán verificadas automáticamente y el acceso podrá restringirse en caso de intentos no autorizados o actividades sospechosas.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🖥️</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Uso de las pantallas</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Las pantallas y formularios están diseñados exclusivamente para la captura, consulta y administración de información. El usuario se compromete a no modificar, eliminar o alterar información sin autorización previa.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🛡️</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Protección de la información</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Toda la información registrada será almacenada en la base de datos correspondiente. El sistema implementa mecanismos de validación, autenticación y seguridad para proteger los datos contra accesos indebidos o manipulaciones no autorizadas.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">👤</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Responsabilidad del usuario</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    El usuario es responsable de todas las acciones realizadas desde su cuenta, incluyendo registros, modificaciones y eliminación de información dentro del sistema. Queda prohibido alterar información o acceder a módulos sin autorización.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">⚙️</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Disponibilidad del sistema</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Las pantallas y controladores podrán entrar en mantenimiento, actualización o presentar interrupciones temporales sin previo aviso, con el objetivo de mejorar el funcionamiento y seguridad del sistema.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🚫</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Restricciones</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Queda prohibido intentar alterar el funcionamiento de los controladores, manipular formularios, acceder a módulos sin permisos o realizar acciones que afecten la integridad de la base de datos y del sistema.
                </div>
            </div>

            <div class="item bg-white rounded-lg p-5" style="border: 1px solid rgba(39, 30, 34, 0.08); transition: all 0.2s ease;">
                <div class="question flex items-center justify-between w-full" style="cursor: pointer; user-select: none;">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">📄</span>
                        <p class="font-semibold text-base" style="margin: 0; color: var(--color-dark);">Modificaciones del sistema</p>
                    </div>
                    <span class="toggle font-bold text-xl" style="color: var(--color-accent); transition: transform 0.2s;">+</span>
                </div>
                <div class="answer text-sm mt-3" style="color: var(--color-dark); opacity: 0.85; line-height: 1.6; font-family: var(--font-body); display: none;">
                    Los desarrolladores podrán modificar pantallas, controladores, formularios y funcionalidades con el fin de mejorar la experiencia, seguridad y rendimiento de la plataforma.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // CONTROLADOR DEL ACORDEÓN (PREGUNTA / RESPUESTA)
    document.querySelectorAll(".item").forEach(item => {
        const question = item.querySelector(".question");
        const answer = item.querySelector(".answer");
        const toggleIcon = item.querySelector(".toggle");

        question.addEventListener("click", () => {
            const isOpen = item.classList.toggle("active");
            
            // Manejo dinámico del renderizado nativo
            answer.style.display = isOpen ? "block" : "none";
            toggleIcon.textContent = isOpen ? "−" : "+";
            toggleIcon.style.transform = isOpen ? "rotate(180deg)" : "rotate(0deg)";
            item.style.backgroundColor = isOpen ? "var(--color-info)" : "var(--color-white)";
        });
    });

    // CONTROLADOR DEL BOTÓN DE ENTRADA
    const checkbox = document.getElementById("accept");
    const button = document.getElementById("btnAceptar");

    checkbox.addEventListener("change", () => {
        const isChecked = checkbox.checked;
        button.disabled = !isChecked;
        
        // Efecto visual dinámico de deshabilitado/habilitado estilo Tailwind
        button.style.opacity = isChecked ? "1" : "0.5";
        button.style.cursor = isChecked ? "pointer" : "not-allowed";
    });
</script>
@endsection