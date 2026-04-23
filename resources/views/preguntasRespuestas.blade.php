<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Preguntas frecuentes</title>
    <link rel="stylesheet" href="{{ asset('css/preguntas.css') }}">
</head>
<body>

<div class="faq-container">

    <!-- HEADER -->
    <div class="faq-header">
        <div class="title">
            <span class="icon">?</span>
            <h1>Preguntas frecuentes</h1>
        </div>

        <a href="{{ url()->previous() }}" class="btn-back">Volver</a>
    </div>


    <!-- CARD -->
    <div class="faq-card">

        <!-- SEARCH -->
        <div class="search-box">
            <input type="text" placeholder="Busca una pregunta...">
            <button>🔍</button>
        </div>


        <!-- ITEM 1 -->
        <div class="faq-item active">
            <div class="faq-question">
                <span class="q-icon">?</span>
                <p>¿Qué es Azziennda y para qué sirve?</p>
                <span class="toggle">+</span>
            </div>

            <div class="faq-answer">
                Azziennda es una herramienta educativa que te permite simular la gestión y toma de decisiones de un negocio...
            </div>
        </div>


        <!-- ITEM 2 -->
        <div class="faq-item">
            <div class="faq-question">
                <span class="q-icon">?</span>
                <p>¿Cómo puedo comenzar a usarlo?</p>
                <span class="toggle">+</span>
            </div>
            <div class="faq-answer">
                Regístrate en la plataforma y sigue el flujo inicial del simulador.
            </div>
        </div>


        <!-- ITEM 3 -->
        <div class="faq-item">
            <div class="faq-question">
                <span class="q-icon">?</span>
                <p>¿Cómo puedo calcular el costo de producción de un producto?</p>
                <span class="toggle">+</span>
            </div>
            <div class="faq-answer">
                Debes considerar materia prima, mano de obra y costos indirectos.
            </div>
        </div>


        <!-- ITEM 4 -->
        <div class="faq-item">
            <div class="faq-question">
                <span class="q-icon">?</span>
                <p>¿Qué son los recursos financieros?</p>
                <span class="toggle">+</span>
            </div>
            <div class="faq-answer">
                Son los recursos económicos que permiten operar y crecer un negocio.
            </div>
        </div>

    </div>

</div>

<script>
    const items = document.querySelectorAll(".faq-item");

    items.forEach(item => {
        item.querySelector(".faq-question").addEventListener("click", () => {
            item.classList.toggle("active");
        });
    });
</script>

</body>
</html>