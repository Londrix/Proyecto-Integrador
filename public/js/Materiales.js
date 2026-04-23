document.addEventListener("DOMContentLoaded", () => {

    const tbody = document.getElementById("tbody");
    const totalGeneralEl = document.getElementById("totalGeneral");

    window.agregarFila = function() {
        crearFila();
    };

    function crearFila({ nombre = "", cantidad = "", precio = "", unidad = "kg" } = {}) {

        const row = document.createElement("tr");

        row.innerHTML = `
            <td><input class="nombre" value="${nombre}"></td>

            <td>
                <select>
                    <option>Materia prima</option>
                    <option>Insumo</option>
                </select>
            </td>

            <td><input type="number" class="cantidad" value="${cantidad}"></td>

            <td>
                <select>
                    <option value="kg">kg</option>
                    <option value="l">l</option>
                    <option value="pz">pz</option>
                </select>
            </td>

            <td><input type="number" class="precio" value="${precio}"></td>

            <td class="total">$0</td>

            <td><span class="delete">🗑</span></td>
        `;

        row.querySelector(".cantidad").addEventListener("input", () => calcularFila(row));
        row.querySelector(".precio").addEventListener("input", () => calcularFila(row));

        row.querySelector(".delete").addEventListener("click", () => {
            row.remove();
            calcularTotalGeneral();
        });

        tbody.appendChild(row);

        calcularFila(row);
    }

    function calcularFila(row) {
        const cantidad = parseFloat(row.querySelector(".cantidad").value) || 0;
        const precio = parseFloat(row.querySelector(".precio").value) || 0;

        const total = cantidad * precio;

        row.querySelector(".total").textContent = "$" + total;

        calcularTotalGeneral();
    }

    function calcularTotalGeneral() {
        let total = 0;

        document.querySelectorAll(".total").forEach(el => {
            total += parseFloat(el.textContent.replace("$", "")) || 0;
        });

        totalGeneralEl.textContent = total;
    }

});