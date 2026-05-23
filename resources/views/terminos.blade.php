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
            <span class="icon">📄</span>
            <h1>Términos y condiciones</h1>
        </div>
    </div>

    <!-- CARD -->
    <div class="terms-card">

        <!-- INTRO -->
        <div class="intro">
            Bienvenido a nuestro simulador. Antes de comenzar, es importante que leas y aceptes
            nuestros términos y condiciones. Al utilizar nuestro sistema, aceptas los siguientes términos:
        </div>

        <!-- ACORDEON -->
        <div class="accordion">

            <!-- ITEM -->
            <div class="item active">
                <div class="question">
                    <span>💻</span>
                    <p>Uso del sistema</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    El usuario acepta utilizar esta plataforma únicamente para las funciones autorizadas dentro del sistema,
                    incluyendo la gestión de productos, proveedores, inventario y demás módulos disponibles.
                    El acceso a cada pantalla dependerá de los permisos asignados por el administrador.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>🔐</span>
                    <p>Acceso mediante autenticación</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    El sistema utiliza controladores de autenticación para validar la identidad de los usuarios.
                    Las credenciales serán verificadas automáticamente y el acceso podrá restringirse
                    en caso de intentos no autorizados o actividades sospechosas.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>🖥️</span>
                    <p>Uso de las pantallas</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    Las pantallas y formularios están diseñados exclusivamente para la captura,
                    consulta y administración de información. El usuario se compromete a no modificar,
                    eliminar o alterar información sin autorización previa.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>🛡️</span>
                    <p>Protección de la información</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    Toda la información registrada será almacenada en la base de datos correspondiente.
                    El sistema implementa mecanismos de validación, autenticación y seguridad para proteger
                    los datos contra accesos indebidos o manipulaciones no autorizadas.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>👤</span>
                    <p>Responsabilidad del usuario</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    El usuario es responsable de todas las acciones realizadas desde su cuenta,
                    incluyendo registros, modificaciones y eliminación de información dentro del sistema.
                    Queda prohibido alterar información o acceder a módulos sin autorización.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>⚙️</span>
                    <p>Disponibilidad del sistema</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    Las pantallas y controladores podrán entrar en mantenimiento,
                    actualización o presentar interrupciones temporales sin previo aviso,
                    con el objetivo de mejorar el funcionamiento y seguridad del sistema.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>🚫</span>
                    <p>Restricciones</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    Queda prohibido intentar alterar el funcionamiento de los controladores,
                    manipular formularios, acceder a módulos sin permisos o realizar acciones
                    que afecten la integridad de la base de datos y del sistema.
                </div>
            </div>

            <!-- ITEM -->
            <div class="item">
                <div class="question">
                    <span>📄</span>
                    <p>Modificaciones del sistema</p>
                    <span class="toggle">+</span>
                </div>

                <div class="answer">
                    Los desarrolladores podrán modificar pantallas, controladores,
                    formularios y funcionalidades con el fin de mejorar la experiencia,
                    seguridad y rendimiento de la plataforma.
                </div>
            </div>

        </div>

        <!-- FORM -->
        <form action="{{ route('terminos.aceptar') }}" method="POST" class="accept-form">

            @csrf

            <div class="checkbox-container">

                <input
                    type="checkbox"
                    id="accept"
                    name="acepta"
                >

                <label for="accept">
                    He leído y acepto los términos y condiciones
                </label>

            </div>

            @error('acepta')
                <p style="color:red;">
                    Debes aceptar los términos y condiciones.
                </p>
            @enderror

            <button
                type="submit"
                id="btnAceptar"
                disabled
            >
                Aceptar
            </button>

        </form>

    </div>

</div>

<script>

    // ACORDEON
    document.querySelectorAll(".item").forEach(item => {

        item.querySelector(".question").addEventListener("click", () => {

            item.classList.toggle("active");

        });

    });

    // BOTON
    const checkbox = document.getElementById("accept");
    const button = document.getElementById("btnAceptar");

    checkbox.addEventListener("change", () => {

        button.disabled = !checkbox.checked;

    });

</script>

</body>
</html>