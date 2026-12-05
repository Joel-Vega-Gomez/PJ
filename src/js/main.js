import "../scss/style.scss"



let navOcult = document.getElementById("navOcult");

let menu = document.getElementById("hamburger2");

// });
menu.addEventListener("click", () => {
    navOcult.classList.toggle('ocult');
});









let catalegProductes = document.getElementById("catalegProductes");

function afegirProducte(e/* Afegeix un producte, i truca actualitzarTotalFila() */){

    // Obté la informació.
    let titolText = e.target.closest("div").querySelector("#titol").textContent;
    let rutaText = e.target.closest("div").querySelector("#imatgeProducte01").src;
    let preuText = e.target.closest("div").querySelector("#preu").textContent;
    let taulaTicket = document.getElementById("taulaTicket");
    

    // Crea els elements.
    let fila = document.createElement("tr");
    let titol = document.createElement("strong");
    let imatge = document.createElement("img");
    let preu = document.createElement("p");
    let quantitat = document.createElement("p");
    let BotoMenys = document.createElement("button");
    let BotoMes = document.createElement("button");
    let BotoEliminar = document.createElement("button");


    // Crear els td per a cada element.
    let tdTitol = document.createElement("td");
    let tdImatge = document.createElement("td");
    let tdPreu = document.createElement("td"); 
    let tdQuantitat = document.createElement("td");
    let tdBotoMenys = document.createElement("td");
    let tdBotoMes = document.createElement("td");
    let tdBotoEliminar = document.createElement("td");


    // Afegeix els continguts respectivament.
    titol.textContent = titolText;
    titol.setAttribute("class", "titolProducte")
    tdTitol.appendChild(titol);

    imatge.setAttribute("src", rutaText);
    tdImatge.appendChild(imatge);

    preu.textContent = preuText;
    tdPreu.appendChild(preu);

    quantitat.textContent = 1;
    quantitat.setAttribute("id", "quantitat");
    tdQuantitat.appendChild(quantitat);

    BotoMenys.textContent = "-";
    tdBotoMenys.appendChild(BotoMenys);

    BotoMes.textContent = "+";
    tdBotoMes.appendChild(BotoMes);

    BotoEliminar.textContent = "B";
    tdBotoEliminar.appendChild(BotoEliminar);


    // Afegeix tots els elements a la fila del producte.
    fila.append(tdTitol, tdImatge, tdPreu, tdBotoMenys, tdBotoMes, tdBotoEliminar);


    // Extreu la llista de productes del ticket.
    let llistaTitolsElements = taulaTicket.getElementsByClassName("titolProducte");
    let llistaTitols = [];
    let titol2;

    for (let i = 0; i < llistaTitolsElements.length; i++) {
        llistaTitols.push(llistaTitolsElements[i].textContent);
        if (llistaTitolsElements[i].textContent == titolText) {
            titol2 = llistaTitolsElements[i];
        }
    }


    // Si el producte no esta s'afegeix, si ja esta augmenta la seva quantitat.
    if (llistaTitols.includes(titolText)) {
        let quantitat2 = parseInt(titol2.closest("tr").querySelector("#quantitat").textContent);
        console.log(titol2.closest("tr").querySelector("#quantitat").textContent = (quantitat2+=1));
    } else {
        taulaTicket.appendChild(fila);
        fila.insertBefore(tdQuantitat, tdBotoMes);
    }
};










// function actualitzarTotalTicket(/* Suma totalFila de tots els productes */){};
// function actualitzarTotalFila(/* Multiplica preuProducte * quantiat i truca actualitzarTotalTicket() */){};


// function augmentarQuantiat(/* Augmenta un producte existent, i truca actualitzarTotalFila() */){};
// function eliminarProducte(){};
// function reduirQuantitat(/* Redueix un producte existent, i truca actualitzarTotalFila(), si arriba a 0 truca eliminarProducte() */){};
// function buidarCarreto(/* Elimina totes les files i truca actualitzarTotalTicket() */){};

catalegProductes.addEventListener("click", (e)=>{
    if (e.target.tagName == "BUTTON" && e.target.id == "comprar") {
    // actualitzarTotalTicket();
    // actualitzarTotalFila();

    afegirProducte(e);
    // augmentarQuantiat();
    // eliminarProducte();
    // reduirQuantitat();
    // buidarCarreto();
    }
})


























// let estaRepetit;
// let rutesExistents = [];
// let quantitats = [];
// let catalegProductes = document.getElementById("catalegProductes");
// let taula = document.getElementById("taulaTicket");
// catalegProductes.addEventListener("clet tdTitol = document.createElement("td");lick", (e) => {
//     estaRepetit = false;
//     let tr = document.createElement("tr");
//     let tdTitol = document.createElement("td");
//     let tdImagen = document.createElement("td");
//     let imatge = document.createElement("img");
//     let tdPreu = document.createElement("td");
//     if (e.target.tagName == "BUTTON" && e.target.id == "comprar") {
//         tdTitol.textContent = e.target.closest("div").querySelector("#titol").textContent;
//         let ruta = e.target.closest("div").querySelector("#imatgeProducte01").src;
//         imatge.setAttribute("src", ruta);
//         if (rutesExistents.includes(ruta)) {
//             estaRepetit = true;
//             for (let i = 0; i < rutesExistents.length; i++) {
//                 if (ruta == rutesExistents[i]) {
//                     quantitats[i] += 1;
//                 }
//             }
//         } else {
//             rutesExistents.push(ruta)
//             quantitats.push(1)
//         }
//         tdImagen.appendChild(imatge);
//         tdPreu.textContent = e.target.closest("div").querySelector("#preu").textContent;

//         if (estaRepetit == false) {
//             tr.appendChild(tdTitol);
//             tr.appendChild(tdImagen);
//             tr.appendChild(tdPreu);
//             let quant = document.createElement("p");
//             quant.setAttribute("class", "quantitat");
//             quant.textContent = 1;
//             tr.appendChild(quant);

//             let botoMenys = document.createElement("button");
//             botoMenys.setAttribute("id", "botoMenys");
//             botoMenys.textContent = "-";
//             tr.appendChild(botoMenys);
//             let botoMes = document.createElement("button");
//             botoMes.setAttribute("id", "botoMes");
//             botoMes.textContent = "+";
//             tr.appendChild(botoMes);

//             tr.style.border = "1px solid black";
//             taula.appendChild(tr);
//         } else {
//             let ticket = document.getElementById("carreto");
//             let quantitatsTicket = ticket.getElementsByClassName("quantitat");
//             for (let i = 0; i < rutesExistents.length; i++) {
//                 if (ruta == rutesExistents[i]) {
//                     let valor = parseInt(quantitatsTicket[i].textContent);
//                     quantitatsTicket[i].textContent = valor += 1;
//                 }
//             }
//         }

//     }
//     if (e.target.tagName == "BUTTON" && e.target.id == "botoMes") {
//         let ruta = e.target.closest("tr").querySelector("img").src;
//         let ticket = document.getElementById("carreto");
//         let quantitatsTicket = ticket.getElementsByClassName("quantitat");
//         for (let i = 0; i < rutesExistents.length; i++) {
//             if (ruta == rutesExistents[i]) {
//                 let valor = parseInt(quantitatsTicket[i].textContent);
//                 quantitatsTicket[i].textContent = valor += 1;
//             }
//         }
//     }
//     if (e.target.tagName == "BUTTON" && e.target.id == "botoMenys") {
//         let ruta = e.target.closest("tr").querySelector("img").src;
//         let ticket = document.getElementById("carreto");
//         let quantitatsTicket = ticket.getElementsByClassName("quantitat");


//         for (let i = 0; i < rutesExistents.length; i++) {
//             if (ruta == rutesExistents[i]) {
//                 let valor = parseInt(quantitatsTicket[i].textContent);
//                 if (valor == 0) {
//                     console.log(e.target.closest("tr"));
//                     let elementAEliminar = e.target.closest("tr");
//                     elementAEliminar.remove();
//                     // Aqui va el
//                 } else {
//                     quantitatsTicket[i].textContent = valor -= 1;
//                 }
//             }
//         }
//     }

// });
