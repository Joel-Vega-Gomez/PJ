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