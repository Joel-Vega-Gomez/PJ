import "../scss/style.scss";


let catalegProductes = document.getElementById("catalegProductes");
let taulaTicket = document.getElementById("taulaTicket");


function afegirProducte(e) {

    // Obté la informació.
    let titolText = e.target.closest("div").querySelector("#titol").textContent;
    let rutaText = e.target.closest("div").querySelector("#imatgeProducte01").src;
    let preuText = e.target.closest("div").querySelector("#preu").textContent;


    // Crea els elements.
    let fila = document.createElement("tr");
    let titol = document.createElement("strong");
    let imatge = document.createElement("img");
    let preu = document.createElement("p");
    let quantitat = document.createElement("p");
    let botoMenys = document.createElement("button");
    let botoMes = document.createElement("button");
    let botoEliminar = document.createElement("button");
    let totalFilaSimbol = document.createElement("p")
    let totalFila = document.createElement("strong");


    // Crear els td per a cada element.
    let tdTitol = document.createElement("td");
    let tdImatge = document.createElement("td");
    let tdPreu = document.createElement("td");
    let tdQuantitat = document.createElement("td");
    let tdBotoMenys = document.createElement("td");
    let tdBotoMes = document.createElement("td");
    let tdBotoEliminar = document.createElement("td");
    let tdTotalFila = document.createElement("td");


    // Afegeix els continguts respectivament.
    titol.textContent = titolText;
    titol.setAttribute("class", "titolProducte")
    tdTitol.appendChild(titol);

    imatge.setAttribute("src", rutaText);
    tdImatge.appendChild(imatge);

    preu.textContent = preuText;
    preu.setAttribute("class", "preu");
    tdPreu.appendChild(preu);

    quantitat.textContent = 1;
    quantitat.setAttribute("class", "quantitat");
    tdQuantitat.appendChild(quantitat);

    botoMenys.textContent = "-";
    botoMenys.setAttribute("id", "restar");
    botoMenys.setAttribute("type", "button");
    tdBotoMenys.appendChild(botoMenys);

    botoMes.textContent = "+";
    botoMes.setAttribute("id", "sumar");
    botoMes.setAttribute("type", "button");
    tdBotoMes.appendChild(botoMes);

    botoEliminar.textContent = "B";
    botoEliminar.setAttribute("id", "eliminar");
    botoEliminar.setAttribute("type", "button");
    tdBotoEliminar.appendChild(botoEliminar);

    totalFila.textContent = preuText;
    totalFila.setAttribute("class", "totalFila");
    totalFilaSimbol.append(totalFila, "€");
    tdTotalFila.appendChild(totalFilaSimbol);

    // Afegeix tots els elements a la fila del producte.
    fila.append(tdTitol, tdImatge, tdPreu, tdBotoMenys, tdBotoMes, tdBotoEliminar, tdTotalFila);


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
        let quantitat2 = parseInt(titol2.closest("tr").querySelector(".quantitat").textContent);
        titol2.closest("tr").querySelector(".quantitat").textContent = (quantitat2 += 1);
    } else {
        taulaTicket.appendChild(fila);
        fila.insertBefore(tdQuantitat, tdBotoMes);
    }


    actualitzarTotalFila();

};





function augmentarQuantiat(e) {

    // Obte la quantiat actual d'un producte.
    let quantitatActual = parseInt(e.target.closest("tr").querySelector(".quantitat").textContent);


    // Augmenta en 1 la quantiat d'un producte determinat.
    e.target.closest("tr").querySelector(".quantitat").textContent = quantitatActual += 1;


    actualitzarTotalFila();

};





function reduirQuantitat(e) {

    // Obte la quantiat actual d'un producte.
    let quantitatActual = parseInt(e.target.closest("tr").querySelector(".quantitat").textContent);


    // Redueix la quantiat pero si baixa de 1uds, elimina el producte.
    if (quantitatActual == 1) {
        eliminarProducte(e);
    } else {
        e.target.closest("tr").querySelector(".quantitat").textContent = quantitatActual -= 1;
    }


    actualitzarTotalFila();

};





function eliminarProducte(e) {

    // Busca la fila i la elimina.
    e.target.closest("tr").remove();


    actualitzarTotalTicket();

}





function buidarCarreto() {

    // Elimina tots els producte del ticket.
    taulaTicket.replaceChildren();

    actualitzarTotalTicket();

}





function actualitzarTotalFila() {

    // Obte tots els productes del ticket.
    let productesTicket = taulaTicket.getElementsByClassName("titolProducte");

    // Recorre els productes i actualitza el preu total.
    for (let i = 0; i < productesTicket.length; i++) {
        productesTicket[i].closest("tr").querySelector(".totalFila").textContent =
            (productesTicket[i].closest("tr").querySelector(".quantitat").textContent *
                productesTicket[i].closest("tr").querySelector(".preu").textContent).toFixed(2);
    }

    actualitzarTotalTicket();

};





function actualitzarTotalTicket() {

    // Obte tots els productes del ticket.
    let productesTicket = taulaTicket.getElementsByClassName("totalFila");

    // Comptador del preu total.
    let preuTotal = 0;

    // Recorre els productes i suma els preus.
    for (let i = 0; i < productesTicket.length; i++) {
        preuTotal += parseFloat(productesTicket[i].textContent);
    }

    // Actualitza el total de cada fila.
    let ticket = taulaTicket.closest("div").querySelector("#totalTicket").textContent = preuTotal.toFixed(2);

};





function enviarTicket() {

    // Obte els registres de la taula i el total del ticket.
    let filasTaula = taulaTicket.getElementsByTagName("tr");
    let totalTicket = taulaTicket.closest("div").querySelector("#totalTicket");

    // Processa la copia.
    for (let i = 0; i < filasTaula.length; i++) {
        filasTaula[i].getElementsByTagName("td")[1].remove();
        filasTaula[i].getElementsByTagName("td")[2].remove();
        filasTaula[i].getElementsByTagName("td")[3].remove();
        filasTaula[i].getElementsByTagName("td")[3].remove();
    }

    // Obte el input a emplenar.
    let campAEmplenar = taulaTicket.closest("form").querySelector("#ticketPortable");

    // Emplena l'input.
    campAEmplenar.value = taulaTicket.outerHTML;

    let pareTotalTicket = document.createElement("p");
    pareTotalTicket.textContent = "Total: ";

    pareTotalTicket.appendChild(totalTicket);


    campAEmplenar.value += pareTotalTicket.outerHTML;

    actualitzarTotalTicket();

}





function desarEnLocal() {

    localStorage.setItem("taulaHTML", taulaTicket.outerHTML);

}





function recarregarDadesLocals() {

    let dadesEmmagatzemades = localStorage.getItem("taulaHTML");
    taulaTicket.replaceChildren();
    taulaTicket.innerHTML = dadesEmmagatzemades;

}


recarregarDadesLocals();


// Delega les repsonsabilitats a cada funció en base a la id del disparador del event.
catalegProductes.addEventListener("click", (e) => {

    switch (e.target.id) {
        case "comprar":
            afegirProducte(e); break;

        case "sumar":
            augmentarQuantiat(e); break;

        case "restar":
            reduirQuantitat(e); break;

        case "eliminar":
            eliminarProducte(e); break;

        case "buidarCarreto":
            buidarCarreto(); break;
    };

    desarEnLocal();

    if (e.target.id == "botoFinalitzar") {
        enviarTicket();
    }
});
