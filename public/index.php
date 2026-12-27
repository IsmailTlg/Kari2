<?php
    //Validation part
    $errors = [];
    $empty = false;
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $errors = [];
        $data = $_POST;
        $nomRegex = '/^[\p{L}\s\'-]{2,40}$/u';
        $telRegex = '/^06[0-9]{8}$/';
        $immatRegex = '/^[0-9]{1,5}-[A-Z]-[0-9]{1,2}$/';
        if (array_key_first($data) === 'nom'){
            if(trim($data['nom']) == ''){
                $errors['nom'] = "nom vide !";
            }
            elseif(!preg_match($nomRegex, $data['nom'])){
                $errors['nom'] = "nom doit etre entre 2 et 40 caracteres!";
            }
            if(trim($data['prenom']) == ''){
                $errors['prenom'] = "prenom vide !";
            }
            elseif(!preg_match($nomRegex, $data['prenom'])){
                $errors['prenom'] = "prenom doit etre entre 2 et 40 caracteres!";
            }
            if(trim($data['telephone']) == ''){
                $errors['telephone'] = "numero de telephone est vide !";
            }
            elseif(!preg_match($telRegex, $data['telephone'])){
                $errors['telephone'] = "numero Telephone doit etre sous form 06XXXXXXXX";
            }
        }
        else{
            if(trim($data['immatriculation']) == ''){
                $errors['immatriculation'] = "immatriculation vide !" ;
            }
            else if (!preg_match($immatRegex, $data['immatriculation'])){
                $errors['immatriculation'] = "immatriculation doit etre avoir la form '12345-A-6'";
            }
            $validePrix = filter_var($data['prix_jour_centim'], FILTER_VALIDATE_INT,
                ['options' => [
                    'min_range' => 20000,
                    'max_range' => 80000
                ]]
            );
            if($validePrix === false){
                $errors['prix_jour_centim'] = "prix doit etre entre 20000 et 80000 centimes";
            }
            elseif(trim($validePrix) == '') {
                $errors['prix_jour_centim'] = "prix vide!";
            }

        }
        if(empty($errors)){
            $empty = true;
        }
        else{
            $empty = false;
        }
    }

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
            action = "" 
            method = "POST" 
            id="formC" 
            class="flex flex-col gap-4 justify-between w-full">
                    <h3 id = "errorsLabel"><?php
                        if(!$empty){
                            echo "Erreurs: <br>";  
                            foreach($errors as $key => $a){
                                echo $a ."<br>";
                        }}
                        else{
                            
                            echo "Valide !";
                            
                        }
                    ?></h3>
                    <input type="text" placeholder="Nom..." 
                        name = "nom"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
  
                    <input type="text" name = "prenom"
                        placeholder="Prenom..."  
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
  
                    <input type="text" name = "telephone"
                        placeholder="Telephone..."  
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                        maxlength = "12">
                    
                    <input type="email" placeholder="Email..." name = "email"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="text" placeholder="Ville..." name = "ville"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="date" placeholder="Date de Permis..." name = "date_permis"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="text" placeholder="source..." name = "source"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="text" placeholder="Remarque..." name = "remarque"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnC" 
                    class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400"
                    >Annuler</button>
                    <button type="submit" 
                    class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800"
                    >Ajouter</button>
                </div>
            </form>
        </dialog>
        <dialog id="Vdialogue" 
        class="fixed inset-0 m-auto w-2/3 p-6 rounded-sm shadow-2xl">
            <form action = "" method = "post" id = "formV"
            class="flex flex-col gap-4 justify-between w-full">
                    <input type="text" name = "immatriculation"
                        placeholder="Immatriculation..."  
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
  
                    <input type="text" name = "marque"
                        placeholder="Marque..."  
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400"
                        maxlength = "12">
                    
                    <input type="text" placeholder="Modele..." name = "modele"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="number" placeholder="Annee..." name = "annee"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="text" placeholder="Carburant..." name = "carburant"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="text" placeholder="Couleur..." name = "couleur"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    
                    <input type="number" placeholder="Prix Par Jour En centimes..." name = "prix_jour_centimes"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">

                    <input type="number" placeholder="Kilometrage..." name = "kilometrage"
                        class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                    <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnV" 
                    class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400"
                    >Annuler</button>
                    <button type="submit" id="submitBtnV"
                    class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800"
                    >Ajouter</button>
                </div>
            </form>
        </dialog>
    </main>
</body>
</html>