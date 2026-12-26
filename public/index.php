<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari</title>
    <link rel="stylesheet" href="src/styling.css">
    <link rel="stylesheet" href="src/output.css">
    <script src = "js/script.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <img src="assets/icons/rental.png" alt="rental icon" width = "60">
            <h2>Kari</h2>
        </nav>
    </header>
    <main>
        <section class = "ajoutBtns">
            <button id="ajoutC">Ajouter Client</button>
            <button id="ajoutV">Ajouter Vehicule</button>
        </section>
        <dialog id="Cdialogue" 
        class="fixed inset-0 m-auto w-2/3 p-6 rounded-sm shadow-2xl">
            <form
            action = "traitement.php" 
            method = "POST" 
            id="ajouterForm" 
            class="flex flex-col gap-4 justify-between w-full">
                <div>
                    <input type="text" placeholder="Nom..." 
                        id="nom" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errName" class="text-xs hidden text-red-500 font-bold">Nom invalide</p>
                </div>
                <div>
                    <input type="text" 
                        placeholder="nom scientifique..." 
                        id="inputNameScie" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errNameScie" class="text-xs hidden text-red-500 font-bold">Invalide Nom scientifique</p>
                </div>
                <div>
                    <select name="category" 
                        id="category" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Category...</option>
                        <option value="Aromatique">Aromatique</option>
                        <option value="Plante d'intérieur">Plante d'intérieur</option>
                        <option value="Arbre fruitier">Arbre fruitier</option>
                        <option value="Succulente">Succulente</option>
                        <option value="Plante ornementale">Plante ornementale</option>
                    </select>
                    <p id="errCategory" class="text-xs hidden text-red-500 font-bold">Invalide Category</p>
                </div>
                <div>
                    <select name="exposition" 
                        id="exposition" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Exposition</option>
                        <option value="Plein soleil">Plein soleil</option>
                        <option value="Mi-ombre">Mi-ombre</option>
                        <option value="Ombre">Ombre</option>
                        <option value="Lumière indirecte">Lumière indirecte</option>
                    </select>
                    <p id="errExposition" class="text-xs hidden text-red-500 font-bold">Invalide Exposition</p>
                </div>
                <div>
                    <select name="watering" 
                        id="watering" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Watering</option>
                        <option value="Fréquent">Fréquent</option>
                        <option value="faible">faible</option>
                        <option value="Modéré">Modéré</option>
                    </select>
                    <p id="errWatering" class="text-xs hidden text-red-500 font-bold">Invalide Watering</p>
                </div>
                <div>
                    <input type="number" placeholder="Quantité..." id="inputQuantity" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errQuantity" class="text-xs hidden text-red-500 font-bold">Invalide Quantity</p>
                </div>
                <div>
                    <input type="number" placeholder="Prix..." id="inputPrix" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errPrix" class="text-xs hidden text-red-500 font-bold">Invalide Prix</p>
                </div>
                <input type="url" id="inputImg" placeholder="lien d'image(optionnel)" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnC" 
                    class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400"
                    >Annuler</button>
                    <button type="submit" id="submitBtn"
                    class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800"
                    >Ajouter</button>
                </div>
            </form>
        </dialog>
        <dialog id="Vdialogue" 
        class="fixed inset-0 m-auto w-2/3 p-6 rounded-sm shadow-2xl">
            <form id="ajouterForm" class="flex flex-col gap-4 justify-between w-full">
                <div>
                    <input type="text" placeholder="Nom..." 
                        id="inputName" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errName" class="text-xs hidden text-red-500 font-bold">Nom invalide</p>
                </div>
                <div>
                    <input type="text" 
                        placeholder="nom scientifique..." 
                        id="inputNameScie" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errNameScie" class="text-xs hidden text-red-500 font-bold">Invalide Nom scientifique</p>
                </div>
                <div>
                    <select name="category" 
                        id="category" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Category...</option>
                        <option value="Aromatique">Aromatique</option>
                        <option value="Plante d'intérieur">Plante d'intérieur</option>
                        <option value="Arbre fruitier">Arbre fruitier</option>
                        <option value="Succulente">Succulente</option>
                        <option value="Plante ornementale">Plante ornementale</option>
                    </select>
                    <p id="errCategory" class="text-xs hidden text-red-500 font-bold">Invalide Category</p>
                </div>
                <div>
                    <select name="exposition" 
                        id="exposition" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Exposition</option>
                        <option value="Plein soleil">Plein soleil</option>
                        <option value="Mi-ombre">Mi-ombre</option>
                        <option value="Ombre">Ombre</option>
                        <option value="Lumière indirecte">Lumière indirecte</option>
                    </select>
                    <p id="errExposition" class="text-xs hidden text-red-500 font-bold">Invalide Exposition</p>
                </div>
                <div>
                    <select name="watering" 
                        id="watering" 
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                    >
                        <option value="" hidden selected>Choisir Watering</option>
                        <option value="Fréquent">Fréquent</option>
                        <option value="faible">faible</option>
                        <option value="Modéré">Modéré</option>
                    </select>
                    <p id="errWatering" class="text-xs hidden text-red-500 font-bold">Invalide Watering</p>
                </div>
                <div>
                    <input type="number" placeholder="Quantité..." id="inputQuantity" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errQuantity" class="text-xs hidden text-red-500 font-bold">Invalide Quantity</p>
                </div>
                <div>
                    <input type="number" placeholder="Prix..." id="inputPrix" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <p id="errPrix" class="text-xs hidden text-red-500 font-bold">Invalide Prix</p>
                </div>
                <input type="url" id="inputImg" placeholder="lien d'image(optionnel)" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnV" 
                    class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400"
                    >Annuler</button>
                    <button type="submit" id="submitBtn"
                    class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800"
                    >Ajouter</button>
                </div>
            </form>
        </dialog>
    </main>
</body>
</html>