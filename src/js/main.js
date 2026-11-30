import "../scss/style.scss"



let navOcult = document.getElementById("navOcult");

let menu = document.getElementById("hamburger2");

// });
menu.addEventListener("click", () => {
    navOcult.classList.toggle('ocult');
});


// body = document.getElementsByTagName("body")[0]
let botoTest = document.getElementById("comprar");
botoTest.addEventListener("click", () => {
    alert("Ha funcionado");
});

// ///////////////////////////////////////
// Queda pendiente delegar el evento a cada boton de compra...
// ///////////////////////////////////////