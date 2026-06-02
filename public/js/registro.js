function togglePass(id, icon) {
    const input = document.getElementById(id);

    input.type = input.type === "password" ? "text" : "password";

    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
}

// VALIDACIÓN
// Nota: En tu HTML el formulario no tiene ID, asegúrate de ponerle id="formulario" o dejar este selector dinámico:
const form = document.getElementById("formulario") || document.querySelector("form");

if (form) {
    form.addEventListener("submit", function(e) {
        let valido = true;

        // Corregido: Ajustados los IDs para que coincidan exactamente con tu Blade 
        // Nota: Tu input de correo no tenía ID en tu HTML, agrégale id="email" o usa estos si los modificas
        const campos = ["password", "confirm"]; 
        
        // Validamos campos vacíos de contraseñas de forma visual
        campos.forEach(id => {
            const input = document.getElementById(id);
            if (!input) return;

            if (!input.value) {
                input.classList.add("error");
                input.classList.remove("success");
                valido = false;
            } else {
                input.classList.remove("error");
                input.classList.add("success");
            }
        });

        const pass = document.getElementById("password");
        const confirm = document.getElementById("confirm");

        // 🛑 VALIDACIÓN DE COINCIDENCIA DE CONTRASEÑAS
        if (pass.value !== confirm.value) {
            e.preventDefault(); // Detiene el envío a Laravel inmediatamente
            confirm.classList.add("error");
            mostrarMensaje("Las contraseñas no coinciden", true);
            return;
        }

        // Si hay campos obligatorios HTML vacíos que el navegador no detectó
        if (!valido) {
            e.preventDefault(); // Detiene el envío
            mostrarMensaje("Completa los campos obligatorios", true);
            return;
        }

    });
}

function mostrarMensaje(texto, error = false) {
    const mensaje = document.getElementById("mensaje");
    if (!mensaje) return;

    mensaje.innerText = texto;
    mensaje.style.display = "block";

    // Manejo de clases según tu diseño (puedes agregar clases de Tailwind aquí si lo requieres)
    if (error) {
        mensaje.classList.add("error");
        mensaje.classList.remove("success");
        // Ejemplo si usas Tailwind: mensaje.style.backgroundColor = "#fee2e2";
    } else {
        mensaje.classList.add("success");
        mensaje.classList.remove("error");
    }

    setTimeout(() => {
        mensaje.style.display = "none";
    }, 3500);
}

function irLogin() {
    // Corregido para que use la ruta correcta de tu aplicación
    window.location.href = "/login";
}