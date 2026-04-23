// =========================
// MENSAJE TIPO TOAST
// =========================
function mostrarMensaje(texto, error = false) {
    let toast = document.getElementById("toast");

    if (!toast) {
        toast = document.createElement("div");
        toast.id = "toast";
        toast.style.position = "fixed";
        toast.style.top = "20px";
        toast.style.right = "20px";
        toast.style.padding = "10px 20px";
        toast.style.color = "white";
        toast.style.borderRadius = "10px";
        toast.style.zIndex = "999";
        document.body.appendChild(toast);
    }

    toast.innerText = texto;
    toast.style.background = error ? "red" : "#4CAF50";
    toast.style.display = "block";

    setTimeout(() => {
        toast.style.display = "none";
    }, 2000);
}


// =========================
// BOTÓN GUARDAR
// =========================
const btnGuardar = document.querySelector(".save");

if (btnGuardar) {
    btnGuardar.addEventListener("click", function (e) {
        e.preventDefault();

        let valido = true;

        document.querySelectorAll("input").forEach(input => {
            if (input.value.trim() === "") {
                input.style.border = "2px solid red";
                valido = false;
            } else {
                input.style.border = "2px solid #4CAF50";
            }
        });

        const pass = document.querySelectorAll("input[type='password']");

        if (pass.length >= 2) {
            if (pass[1].value !== pass[2]?.value) {
                mostrarMensaje("Las contraseñas no coinciden", true);
                return;
            }
        }

        if (valido) {
            mostrarMensaje("Guardado correctamente ✔");
        } else {
            mostrarMensaje("Completa los campos", true);
        }
    });
}


// =========================
// BOTÓN CANCELAR
// =========================
const btnCancel = document.querySelector(".cancel");

if (btnCancel) {
    btnCancel.addEventListener("click", function () {
        location.reload();
    });
}


// =========================
// BOTÓN VOLVER
// =========================
const btnVolver = document.querySelector(".btn-green");

if (btnVolver) {
    btnVolver.addEventListener("click", function () {
        mostrarMensaje("Regresando...");
        // Puedes redirigir aquí si quieres:
        // window.location.href = "perfil.html";
    });
}


// =========================
// VER CONTRASEÑA 👁
// =========================
document.querySelectorAll(".input-icon i").forEach(icon => {
    icon.addEventListener("click", function () {
        const input = this.previousElementSibling;

        if (input.type === "password") {
            input.type = "text";
            this.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            input.type = "password";
            this.classList.replace("fa-eye-slash", "fa-eye");
        }
    });
});


// =========================
// BOTONES DE TEMA (SI EXISTEN)
// =========================
const temaBtns = document.querySelectorAll(".theme button");

temaBtns.forEach(btn => {
    btn.addEventListener("click", function () {

        temaBtns.forEach(b => b.classList.remove("active"));
        this.classList.add("active");

        if (this.textContent.includes("Oscuro")) {
            document.body.style.background = "#1e1e1e";
            document.querySelector(".main").style.background = "#2b2b2b";
            document.querySelector(".card").style.background = "#333";
            document.querySelector(".card").style.color = "white";
        } else {
            location.reload();
        }

    });
});