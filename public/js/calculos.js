document.querySelector("form").addEventListener("submit", function(e) {

    let costo = document.querySelector("[name='costo']").value;
    let cantidad = document.querySelector("[name='cantidad']").value;
    let margen = document.querySelector("[name='margen']").value;

    if (costo === "" || cantidad === "" || margen === "") {
        alert("Completa todos los campos");
        e.preventDefault();
    }

    if (cantidad <= 0) {
        alert("La cantidad debe ser mayor a 0");
        e.preventDefault();
    }
});