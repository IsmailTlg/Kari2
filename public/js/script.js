const Cdialogue = document.getElementById("Cdialogue");
const Vdialogue = document.getElementById("Vdialogue");
const ajoutCBtn = document.getElementById("ajoutC");
const ajoutVBtn = document.getElementById("ajoutV");
const annulerBtnC = document.getElementById("annulerBtnC");
const annulerBtnV = document.getElementById("annulerBtnV");

if (ajoutCBtn && Cdialogue) {
    ajoutCBtn.addEventListener("click", () => {
        Cdialogue.showModal();
    });
}

if (ajoutVBtn && Vdialogue) {
    ajoutVBtn.addEventListener("click", () => {
        Vdialogue.showModal();
    });
}

if (annulerBtnC && Cdialogue) {
    annulerBtnC.addEventListener("click", () => {
        Cdialogue.close();
    });
}

if (annulerBtnV && Vdialogue) {
    annulerBtnV.addEventListener("click", () => {
        Vdialogue.close();
    });
}

if (window.__OPEN_DIALOG__ === "client" && Cdialogue) {
    Cdialogue.showModal();
}

if (window.__OPEN_DIALOG__ === "vehicule" && Vdialogue) {
    Vdialogue.showModal();
}
