function guardarEmpresa() {
    const empresa = document.getElementById("empresa").value;
    const giro = document.getElementById("giro").value;

    if (!empresa || !giro) {
        alert("Completa todos los campos");
        return;
    }

    localStorage.setItem("empresa", JSON.stringify({ empresa, giro }));

    const mensaje = document.getElementById("mensaje");
    mensaje.classList.add("show");

    setTimeout(() => {
        mensaje.classList.remove("show");
    }, 2000);
}

window.onload = function () {
    const data = JSON.parse(localStorage.getItem("empresa"));

    if (data) {
        document.getElementById("empresa").value = data.empresa;
        document.getElementById("giro").value = data.giro;
    }
};

function siguiente() {
    alert("Siguiente paso...");
}

function anterior() {
    alert("Pantalla anterior...");
}
