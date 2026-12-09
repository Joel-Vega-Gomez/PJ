import "../scss/style.scss"

if (localStorage.length === 0) {
    let img = document.getElementById("tickComandes");
    img.classList.remove("hiden");
} else {
    console.log("localStorage tiene datos");
    let section = document.getElementById("crearComanda");
    section.classList.remove("hiden");
}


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
        let fila = container2[i];

        if (!fila.querySelector(".titolProducte")) {
            continue;
        }

        ticket.push({
            producte: fila.querySelector(".titolProducte").textContent,
            preu: parseFloat(fila.querySelector(".preu").textContent),
            quantitat: parseInt(fila.querySelector(".quantitat").textContent),
            subtotal: parseFloat(fila.querySelector(".totalFila").textContent)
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
    localStorage.clear();

});