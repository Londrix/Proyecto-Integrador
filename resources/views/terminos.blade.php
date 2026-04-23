<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Términos y condiciones</title>
    <link rel="stylesheet" href="{{ asset('css/terminos.css') }}">
</head>
<body>

<div class="terms-container">

    <!-- HEADER -->
    <div class="terms-header">
        <div class="title">
            <span class="icon">?</span>
            <h1>Términos y condiciones</h1>
        </div>
    </div>


    <!-- CARD -->
    <div class="terms-card">

        <!-- INTRO -->
        <div class="intro">
            Bienvenido a nuestro Simulador. Antes de comenzar, es importante que leas y aceptes
            nuestros términos y condiciones. Al utilizar nuestro simulador, aceptas los siguientes términos:
        </div>


        <!-- ACORDEON -->
        <div class="accordion">

            <!-- ITEM -->
            <div class="item active">
                <div class="question">
                    <span>💻</span>
                    <p>Uso del simulador</p>
                    <span class="toggle">+</span>
                </div>
                <div class="answer">
                    El simulador está diseñado para fines educativos y de simulación empresarial...
                </div>
            </div>

            <div class="item">
                <div class="question">
                    <span>🛡️</span>
                    <p>Privacidad y seguridad</p>
                    <span class="toggle">+</span>
                </div>
                <div class="answer">
                    Protegemos tus datos conforme a buenas prácticas de seguridad...
                </div>
            </div>

            <div class="item">
                <div class="question">
                    <span>👤</span>
                    <p>Responsabilidades del usuario</p>
                    <span class="toggle">+</span>
                </div>
                <div class="answer">
                    El usuario se compromete a usar la plataforma de forma ética...
                </div>
            </div>

            <div class="item">
                <div class="question">
                    <span>📄</span>
                    <p>Modificaciones y actualizaciones</p>
                    <span class="toggle">+</span>
                </div>
                <div class="answer">
                    Nos reservamos el derecho de modificar estos términos en cualquier momento...
                </div>
            </div>

        </div>


        <!-- CHECK -->
        <div class="check-box">
            <input type="checkbox" id="accept">
            <label for="accept">He leído y acepto los términos y condiciones</label>
        </div>


        <!-- BOTON -->
        <button id="btnAceptar" disabled>Aceptar</button>

    </div>

</div>


<script>
    // acordeón
    document.querySelectorAll(".item").forEach(item => {
        item.querySelector(".question").addEventListener("click", () => {
            item.classList.toggle("active");
        });
    });

    // habilitar botón
    const checkbox = document.getElementById("accept");
    const button = document.getElementById("btnAceptar");

    checkbox.addEventListener("change", () => {
        button.disabled = !checkbox.checked;
    });
</script>

</body>
</html>