//dialog for adding client/vehicule (and attaching errors to it)
const Cdialogue = document.getElementById("Cdialogue")
const Vdialogue = document.getElementById("Vdialogue")
const ajoutCBtn = document.getElementById("ajoutC")
const ajoutVBtn = document.getElementById("ajoutV")
const annulerBtnC = document.getElementById("annulerBtnC")
const annulerBtnV = document.getElementById("annulerBtnV")
const errorsLabel = document.getElementById("errorsLabel")
const formC = document.getElementById("formC")
const formV = document.getElementById("formV")
ajoutCBtn.addEventListener("click", () => {
    Cdialogue.show()
})
ajoutVBtn.addEventListener("click", () => {
    Vdialogue.show()
})
console.log(annulerBtnC)
annulerBtnC.addEventListener('click', () => {
    Cdialogue.close()
})
annulerBtnV.addEventListener('click', () => {
    Vdialogue.close()
});

formC.addEventListener('submit', (e) => {
    if(errorsLabel.textContent != "Valide !"){
        e.preventDefault();
    }
    

})