import "../scss/style.scss"

if (localStorage.length === 0) {
    console.log("localStorage está vacío");
    
    // Hacer la animacion.


} else {
    console.log("localStorage tiene datos");

    let section = document.getElementById("crearComanda");
    section.classList.remove("hiden");
}

// let section = document.getElementById("crearComanda");
// // section.classList.remove("hiden");

let container = document.getElementById("comandaContainer");
let container2 = container.getElementsByTagName("tr");
let total = document.getElementById("totalTicket").textContent;



let form = document.getElementById("formulariDadesComprador");

let ticket = [];
let dadesClient;


let nom;
let telefon;
let email;


form.addEventListener("submit", (e) => {
    for (let i = 0; i < container2.length; i++) {
        ticket.push({
            producte: container2[i].querySelector(".titolProducte").textContent,
            preu: parseFloat(container2[i].querySelector(".preu").textContent),
            quantitat: parseInt(container2[i].querySelector(".quantitat").textContent),
            subtotal: parseFloat(container2[i].querySelector(".totalFila").textContent)
        });
    }

    nom = document.getElementById("nombre").value;
    telefon = document.getElementById("telefono").value;
    email = document.getElementById("correu").value;

    dadesClient = {
        nom: nom,
        telefon: telefon,
        email: email
    }

    let comanda = {
        ticket: ticket,
        total: total,
        dadesClient: dadesClient
    };

    document.getElementById("comandaJSON").value = JSON.stringify(comanda);
    // localStorage.removeItem("taulaHTML");
    localStorage.clear();

});