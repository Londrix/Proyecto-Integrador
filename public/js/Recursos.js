// ========================
// NAVEGACIÓN (RUTAS)
// ========================

function irInicio() {
    // window.location.href = "/inicio";
    console.log("Ir a Inicio");
}

function irEmpresas() {
    // window.location.href = "/empresas";
    console.log("Ir a Empresas");
}

function irAjustes() {
    // window.location.href = "/ajustes";
    console.log("Ir a Ajustes");
}

// ========================
// BOTONES
// ========================

function guardar() {
    const data = obtenerDatos();

    console.log("Guardar progreso:", data);

    // EJEMPLO BACKEND
    // fetch('/guardar', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify(data)
    // });
}

function siguiente() {
    const data = obtenerDatos();

    console.log("Siguiente:", data);

    // window.location.href = "/siguiente";
}

function anterior() {
    console.log("Anterior");

    // window.location.href = "/anterior";
}

// ========================
// DATOS DEL FORM
// ========================

function obtenerDatos() {
    return {
        monto: document.getElementById("monto").value,
        flujo: document.getElementById("flujo").value,
        fijos: document.getElementById("fijos").value,
        variables: document.getElementById("variables").value
    };
}