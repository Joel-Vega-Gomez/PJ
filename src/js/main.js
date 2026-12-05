import "../scss/style.scss"



let navOcult = document.getElementById("navOcult");

let menu = document.getElementById("hamburger2");

// });
menu.addEventListener("click", () => {
    navOcult.classList.toggle('ocult');
});

