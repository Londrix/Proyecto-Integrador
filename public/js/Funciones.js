// GUARDAR PROGRESO
function guardarProgreso() {
    const tipo = document.getElementById("tipo").value;
    const nombre = document.getElementById("nombre").value;
    const descripcion = document.getElementById("descripcion").value;

    if (!tipo || !nombre) {
        alert("Completa los campos obligatorios");
        return;
    }

    const data = { tipo, nombre, descripcion };
    localStorage.setItem("oferta", JSON.stringify(data));

    // MENSAJE DINÁMICO
    const mensaje = document.getElementById("mensaje");
    mensaje.innerText = "✔ " + nombre + " guardado correctamente";
    mensaje.classList.add("show");

    setTimeout(() => {
        mensaje.classList.remove("show");
    }, 2000);
}

// CARGAR DATOS
window.onload = function () {
    const data = JSON.parse(localStorage.getItem("oferta"));

    if (data) {
        document.getElementById("tipo").value = data.tipo;
        document.getElementById("nombre").value = data.nombre;
        document.getElementById("descripcion").value = data.descripcion;
    }
};

// BOTÓN SIGUIENTE
function siguiente() {
    const tipo = document.getElementById("tipo").value;
    const nombre = document.getElementById("nombre").value;

    if (!tipo || !nombre) {
        alert("Completa los campos");
        return;
    }

    alert("Pasando a la siguiente pantalla...");
}

// BOTÓN ANTERIOR
function anterior() {
    alert("Regresando...");
}