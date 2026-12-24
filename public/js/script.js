//dialog for adding client/vehicule
const Cdialogue = document.getElementById("Cdialogue")
const Vdialogue = document.getElementById("Vdialogue")
const ajoutCBtn = document.getElementById("ajoutC")
const ajoutVBtn = document.getElementById("ajoutV")
const annulerBtnC = document.getElementById("annulerBtnC")
const annulerBtnV = document.getElementById("annulerBtnV")
ajoutCBtn.addEventListener("click", () => {
    Cdialogue.show()
})
ajoutVBtn.addEventListener("click", () => {
    Vdialogue.show()
})
annulerBtnC.addEventListener('click', () => {
    Cdialogue.close()
})
annulerBtnV.addEventListener('click', () => {
    Vdialogue.close()
})