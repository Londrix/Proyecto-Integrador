function togglePass(id, icon) {
    const input = document.getElementById(id);

    input.type = input.type === "password" ? "text" : "password";

    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
}

// VALIDACIÓN
document.getElementById("formulario").addEventListener("submit", function(e) {
    e.preventDefault();

    let valido = true;

    const campos = ["nombre","correo","password","confirm"];

    campos.forEach(id => {
        const input = document.getElementById(id);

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

    if (pass.value !== confirm.value) {
        confirm.classList.add("error");
        mostrarMensaje("Las contraseñas no coinciden", true);
        return;
    }

    if (valido) {
        mostrarMensaje("Cuenta creada correctamente ✔");
    } else {
        mostrarMensaje("Completa los campos", true);
    }
});

function mostrarMensaje(texto, error = false) {
    const mensaje = document.getElementById("mensaje");
    mensaje.innerText = texto;
    mensaje.style.display = "block";

    mensaje.classList.toggle("error", error);

    setTimeout(() => {
        mensaje.style.display = "none";
    }, 2500);
}

function irLogin() {
    window.location.href = "login.html";
}