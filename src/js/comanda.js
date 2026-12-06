import "../scss/style.scss"


let container = document.getElementById("comandaContainer");
let container2 = container.getElementsByTagName("tr");
let total = document.getElementById("totalTicket").textContent;



let form = document.getElementById("formulariDadesComprador");

let ticket = [];
let dadesClient;


let nom
let telefon
let email

// let boton = form.querySelector("#enviar");


form.addEventListener("submit", () => {
    for (let i = 0; i < container2.length; i++) {
        console.log(container2[i].querySelector(".titolProducte").textContent);
        console.log(container2[i].querySelector(".preu").textContent);
        console.log(container2[i].querySelector(".quantitat").textContent);
        console.log(container2[i].querySelector(".totalFila").textContent);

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

    console.log(nom);
    console.log(telefon);
    console.log(email);

    let comanda = {
        ticket: ticket,
        total: total,
        dadesClient: dadesClient
    };

    document.getElementById("comandaJSON").value = JSON.stringify(comanda);
    localStorage.removeItem("taulaHTML");
});



// for (let i = 0; i < container2.length; i++) {
//     console.log(container2[i].querySelector(".titolProducte").textContent); 
//     console.log(container2[i].querySelector(".preu").textContent); 
//     console.log(container2[i].querySelector(".quantitat").textContent); 
//     console.log(container2[i].querySelector(".totalFila").textContent); 
// }




// for (let j = 0; j < form.length; j++) {
//     console.log(form[j]); 
//     nom = document.getElementById("nombre").value;
//     telefon = document.getElementById("telefono").value;
//     email = document.getElementById("correu").value;

//     console.log(nom); 
//     console.log(telefon); 
//     console.log(email); 
// }


// dadesClient = {
//     nom: nom,
//     telefon: telefon,
//     email: email
// }



