const tbody = document.getElementById("tbody");

function agregarFila(nombre="", cantidad="", precio="", unidad="kg") {

    const row = document.createElement("tr");

    row.innerHTML = `
        <td><input value="${nombre}"></td>

        <td>
            <select>
                <option>Materia prima</option>
                <option>Insumo</option>
            </select>
        </td>

        <td><input type="number" value="${cantidad}" oninput="calcular(this)"></td>

        <td>
            <select>
                <option ${unidad=="kg"?"selected":""}>kg</option>
                <option ${unidad=="l"?"selected":""}>l</option>
                <option ${unidad=="pz"?"selected":""}>pz</option>
            </select>
        </td>

        <td><input type="number" value="${precio}" oninput="calcular(this)"></td>

        <td class="total">$0</td>

        <td class="delete" onclick="eliminarFila(this)">🗑</td>
    `;

    tbody.appendChild(row);
}

function calcular(input) {
    const row = input.parentElement.parentElement;

    const cantidad = row.children[2].children[0].value;
    const precio = row.children[4].children[0].value;

    const total = (cantidad * precio) || 0;

    row.querySelector(".total").innerText = "$" + total;

    calcularTotalGeneral();
}

function calcularTotalGeneral() {
    let total = 0;

    document.querySelectorAll(".total").forEach(td => {
        total += parseFloat(td.innerText.replace("$","")) || 0;
    });

    document.getElementById("totalGeneral").innerText = total;
}

function eliminarFila(btn) {
    btn.parentElement.remove();
    calcularTotalGeneral();
}

/* FILAS INICIALES (como en tu imagen) */
agregarFila("Harina", 10, 15, "kg");
agregarFila("Azúcar", 5, 20, "kg");
agregarFila("Leche", 2, 25, "l");
agregarFila("", "", "", "pz");