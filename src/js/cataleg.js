import "../scss/style.scss";
// function eliminarProducte(){}
let cataleg = document.getElementById("cataleg");

cataleg.addEventListener("click", (e) => {// function eliminarProducte(){}
    let cataleg = document.getElementById("cataleg");

    cataleg.addEventListener("click", (e) => {
        if (e.target.classList.contains("eliminar")) {
            // e.target.closest("tr").remove();
        }

    });
    if (e.target.classList.contains("eliminar")) {
        // e.target.closest("tr").remove();
    }

});

// Canviar la imatge visualment
let input = document.querySelector('input[type="file"]');
let img = document.getElementById("edicioONouProducte").querySelector('img');
input.addEventListener('change', function () {if (this.files[0]) {img.src = URL.createObjectURL(this.files[0])}});