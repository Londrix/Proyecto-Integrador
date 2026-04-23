// ====== GENERAR PDF ======
document.addEventListener("DOMContentLoaded", () => {

    const btnPDF = document.querySelector(".btn-pdf");

    if (btnPDF) {
        btnPDF.addEventListener("click", () => {

            const elemento = document.querySelector(".card-principal");

            const opciones = {
                margin: 10,
                filename: 'resumen_proyecto.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opciones).from(elemento).save();
        });
    }

});