<?php
    // Validation, CRUD, and search part
    require_once __DIR__ . '/../config/db.php';

    $errors = [];
    $message = '';
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST;
        $formType = $data['form_type'] ?? '';
        $nomRegex = '/^[\p{L}\s\'-]{2,40}$/u';
        $telRegex = '/^06[0-9]{8}$/';
        $immatRegex = '/^[0-9]{1,5}-[A-Z]-[0-9]{1,2}$/';

        if ($formType === 'client') {
            $nom = trim($data['nom'] ?? '');
            $prenom = trim($data['prenom'] ?? '');
            $tel = trim($data['telephone'] ?? '');

            if ($nom === '') {
                $errors['nom'] = "nom vide !";
            } elseif (!preg_match($nomRegex, $nom)) {
                $errors['nom'] = "nom doit etre entre 2 et 40 caracteres!";
            }

            if ($prenom === '') {
                $errors['prenom'] = "prenom vide !";
            } elseif (!preg_match($nomRegex, $prenom)) {
                $errors['prenom'] = "prenom doit etre entre 2 et 40 caracteres!";
            }

            if ($tel === '') {
                $errors['telephone'] = "numero de telephone est vide !";
            } elseif (!preg_match($telRegex, $tel)) {
                $errors['telephone'] = "numero Telephone doit etre sous form 06XXXXXXXX";
            }

            if (empty($errors)) {
                try {
                    $stmt = $pdo->prepare(
                        "INSERT INTO CLIENTS (TELEPHONE, NOM, PRENOM, EMAIL, VILLE, DATE_PERMIS, SOURCE, REMARQUE)
                         VALUES (:tel, :nom, :prenom, :email, :ville, :date_permis, :source, :remarque)"
                    );
                    $stmt->execute([
                        ':tel' => $tel,
                        ':nom' => $nom,
                        ':prenom' => $prenom,
                        ':email' => trim($data['email'] ?? '') !== '' ? trim($data['email']) : null,
                        ':ville' => trim($data['ville'] ?? '') !== '' ? trim($data['ville']) : null,
                        ':date_permis' => trim($data['date_permis'] ?? '') !== '' ? trim($data['date_permis']) : null,
                        ':source' => trim($data['source'] ?? '') !== '' ? trim($data['source']) : null,
                        ':remarque' => trim($data['remarque'] ?? '') !== '' ? trim($data['remarque']) : null,
                    ]);
                    $message = "Client ajoute !";
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors['db'] = "Impossible d'ajouter le client.";
                }
            }
        } elseif ($formType === 'update_client') {
            $tel = trim($data['telephone'] ?? '');
            $nom = trim($data['nom'] ?? '');
            $prenom = trim($data['prenom'] ?? '');

            if ($nom === '' || !preg_match($nomRegex, $nom)) {
                $errors['nom'] = "nom doit etre entre 2 et 40 caracteres!";
            }
            if ($prenom === '' || !preg_match($nomRegex, $prenom)) {
                $errors['prenom'] = "prenom doit etre entre 2 et 40 caracteres!";
            }

            if (empty($errors)) {
                try {
                    $stmt = $pdo->prepare(
                        "UPDATE CLIENTS
                         SET NOM = :nom, PRENOM = :prenom, VILLE = :ville, REMARQUE = :remarque
                         WHERE TELEPHONE = :tel"
                    );
                    $stmt->execute([
                        ':tel' => $tel,
                        ':nom' => $nom,
                        ':prenom' => $prenom,
                        ':ville' => trim($data['ville'] ?? '') !== '' ? trim($data['ville']) : null,
                        ':remarque' => trim($data['remarque'] ?? '') !== '' ? trim($data['remarque']) : null,
                    ]);
                    $message = "Client mis a jour !";
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors['db'] = "Impossible de mettre a jour le client.";
                }
            }
        } elseif ($formType === 'vehicule') {
            $immat = strtoupper(trim($data['immatriculation'] ?? ''));
            $prix = filter_var(
                $data['prix_jour_centimes'] ?? '',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 20000, 'max_range' => 80000]]
            );

            if ($immat === '') {
                $errors['immatriculation'] = "immatriculation vide !";
            } elseif (!preg_match($immatRegex, $immat)) {
                $errors['immatriculation'] = "immatriculation doit etre avoir la form '12345-A-6'";
            }

            if ($prix === false) {
                $errors['prix_jour_centimes'] = "prix doit etre entre 20000 et 80000 centimes";
            }

            if (empty($errors)) {
                try {
                    $stmt = $pdo->prepare(
                        "INSERT INTO VEHICULES (IMMATRICULATION, MARQUE, MODELE, ANNEE, CARBURANT, COULEUR, PRIX_JOUR_CENTIMES, KILOMETRAGE)
                         VALUES (:immat, :marque, :modele, :annee, :carburant, :couleur, :prix, :km)"
                    );
                    $stmt->execute([
                        ':immat' => $immat,
                        ':marque' => trim($data['marque'] ?? ''),
                        ':modele' => trim($data['modele'] ?? ''),
                        ':annee' => (int) ($data['annee'] ?? 2024),
                        ':carburant' => trim($data['carburant'] ?? ''),
                        ':couleur' => trim($data['couleur'] ?? ''),
                        ':prix' => $prix,
                        ':km' => (int) ($data['kilometrage'] ?? 0),
                    ]);
                    $message = "Vehicule ajoute !";
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors['db'] = "Impossible d'ajouter le vehicule.";
                }
            }
        } elseif ($formType === 'update_vehicule') {
            $immat = strtoupper(trim($data['immatriculation'] ?? ''));
            $prix = filter_var(
                $data['prix_jour_centimes'] ?? '',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 20000, 'max_range' => 80000]]
            );

            if ($prix === false) {
                $errors['prix_jour_centimes'] = "prix doit etre entre 20000 et 80000 centimes";
            }

            if (empty($errors)) {
                try {
                    $stmt = $pdo->prepare(
                        "UPDATE VEHICULES
                         SET MARQUE = :marque, MODELE = :modele, PRIX_JOUR_CENTIMES = :prix
                         WHERE IMMATRICULATION = :immat"
                    );
                    $stmt->execute([
                        ':immat' => $immat,
                        ':marque' => trim($data['marque'] ?? ''),
                        ':modele' => trim($data['modele'] ?? ''),
                        ':prix' => $prix,
                    ]);
                    $message = "Vehicule mis a jour !";
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors['db'] = "Impossible de mettre a jour le vehicule.";
                }
            }
        } elseif ($formType === 'delete_client') {
            $tel = trim($data['telephone'] ?? '');
            try {
                $check = $pdo->prepare("SELECT COUNT(*) FROM RESERVATIONS WHERE TELEPHONE_CLIENT = :tel");
                $check->execute([':tel' => $tel]);
                if ((int) $check->fetchColumn() > 0) {
                    $errors['delete'] = "Suppression refusee : ce client a des reservations.";
                } else {
                    $del = $pdo->prepare("DELETE FROM CLIENTS WHERE TELEPHONE = :tel");
                    $del->execute([':tel' => $tel]);
                    $message = "Client supprime !";
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors['db'] = "Impossible de supprimer le client.";
            }
        } elseif ($formType === 'delete_vehicule') {
            $immat = strtoupper(trim($data['immatriculation'] ?? ''));
            try {
                $check = $pdo->prepare("SELECT COUNT(*) FROM RESERVATIONS WHERE IMMATRICULATION = :immat");
                $check->execute([':immat' => $immat]);
                if ((int) $check->fetchColumn() > 0) {
                    $errors['delete'] = "Suppression refusee : ce vehicule a des reservations.";
                } else {
                    $del = $pdo->prepare("DELETE FROM VEHICULES WHERE IMMATRICULATION = :immat");
                    $del->execute([':immat' => $immat]);
                    $message = "Vehicule supprime !";
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors['db'] = "Impossible de supprimer le vehicule.";
            }
        }
    }

    $search = trim($_GET['q'] ?? '');
    if ($search !== '') {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
        $stmt = $pdo->prepare("SELECT * FROM CLIENTS WHERE NOM LIKE :q OR PRENOM LIKE :q ORDER BY NOM");
        $stmt->execute([':q' => '%' . $escaped . '%']);
        $clients = $stmt->fetchAll();
    } else {
        $clients = $pdo->query("SELECT * FROM CLIENTS ORDER BY NOM")->fetchAll();
    }

    $vehicules = $pdo->query("SELECT * FROM VEHICULES ORDER BY IMMATRICULATION")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari</title>
    <link rel="stylesheet" href="src/styling.css">
    <link rel="stylesheet" href="src/output.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <img src="assets/icons/rental.png" alt="rental icon" width="60">
            <h2>Kari</h2>
        </nav>
    </header>
    <main>
        <section class="ajoutBtns">
            <button id="ajoutC">Ajouter Client</button>
            <button id="ajoutV">Ajouter Vehicule</button>
        </section>

        <?php if ($message !== ''): ?>
            <p class="p-3 my-2 bg-emerald-100"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="p-3 my-2 bg-red-100">
                <?php foreach ($errors as $a): ?>
                    <?php echo htmlspecialchars($a, ENT_QUOTES, 'UTF-8'); ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="" class="my-4 flex gap-2">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Rechercher un client..." class="border px-2 py-1">
            <button type="submit" class="border px-3 py-1">Chercher</button>
        </form>

        <table class="w-full border my-4">
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td class="border p-2"><?php echo htmlspecialchars($c['TELEPHONE'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="border p-2"><?php echo htmlspecialchars($c['NOM'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="border p-2"><?php echo htmlspecialchars($c['PRENOM'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="border p-2">
                        <form method="POST" action="" class="flex gap-1">
                            <input type="hidden" name="form_type" value="update_client">
                            <input type="hidden" name="telephone" value="<?php echo htmlspecialchars($c['TELEPHONE'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="text" name="nom" value="<?php echo htmlspecialchars($c['NOM'], ENT_QUOTES, 'UTF-8'); ?>" class="border px-1 w-28">
                            <input type="text" name="prenom" value="<?php echo htmlspecialchars($c['PRENOM'], ENT_QUOTES, 'UTF-8'); ?>" class="border px-1 w-28">
                            <input type="text" name="ville" value="<?php echo htmlspecialchars((string) ($c['VILLE'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ville" class="border px-1 w-24">
                            <input type="text" name="remarque" value="<?php echo htmlspecialchars((string) ($c['REMARQUE'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Remarque" class="border px-1 w-28">
                            <button type="submit" class="border px-2">Modifier</button>
                        </form>
                    </td>
                    <td class="border p-2">
                        <form method="POST" action="">
                            <input type="hidden" name="form_type" value="delete_client">
                            <input type="hidden" name="telephone" value="<?php echo htmlspecialchars($c['TELEPHONE'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <table class="w-full border my-4">
            <?php foreach ($vehicules as $v): ?>
                <tr>
                    <td class="border p-2"><?php echo htmlspecialchars($v['IMMATRICULATION'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="border p-2">
                        <form method="POST" action="" class="flex gap-1">
                            <input type="hidden" name="form_type" value="update_vehicule">
                            <input type="hidden" name="immatriculation" value="<?php echo htmlspecialchars($v['IMMATRICULATION'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="text" name="marque" value="<?php echo htmlspecialchars($v['MARQUE'], ENT_QUOTES, 'UTF-8'); ?>" class="border px-1 w-24">
                            <input type="text" name="modele" value="<?php echo htmlspecialchars($v['MODELE'], ENT_QUOTES, 'UTF-8'); ?>" class="border px-1 w-28">
                            <input type="number" name="prix_jour_centimes" value="<?php echo htmlspecialchars((string) $v['PRIX_JOUR_CENTIMES'], ENT_QUOTES, 'UTF-8'); ?>" class="border px-1 w-28">
                            <button type="submit" class="border px-2">Modifier</button>
                        </form>
                    </td>
                    <td class="border p-2">
                        <form method="POST" action="">
                            <input type="hidden" name="form_type" value="delete_vehicule">
                            <input type="hidden" name="immatriculation" value="<?php echo htmlspecialchars($v['IMMATRICULATION'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <dialog id="Cdialogue" class="fixed inset-0 m-auto w-2/3 p-6 rounded-sm shadow-2xl">
            <form action="" method="POST" id="formC" class="flex flex-col gap-4 justify-between w-full">
                <input type="hidden" name="form_type" value="client">
                <input type="text" placeholder="Nom..." name="nom" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" name="prenom" placeholder="Prenom..." class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" name="telephone" placeholder="Telephone..." class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400" maxlength="12">
                <input type="email" placeholder="Email..." name="email" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" placeholder="Ville..." name="ville" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="date" placeholder="Date de Permis..." name="date_permis" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" placeholder="source..." name="source" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" placeholder="Remarque..." name="remarque" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnC" class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400">Annuler</button>
                    <button type="submit" class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800">Ajouter</button>
                </div>
            </form>
        </dialog>

        <dialog id="Vdialogue" class="fixed inset-0 m-auto w-2/3 p-6 rounded-sm shadow-2xl">
            <form action="" method="post" id="formV" class="flex flex-col gap-4 justify-between w-full">
                <input type="hidden" name="form_type" value="vehicule">
                <input type="text" name="immatriculation" placeholder="Immatriculation..." class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" name="marque" placeholder="Marque..." class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400" maxlength="12">
                <input type="text" placeholder="Modele..." name="modele" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="number" placeholder="Annee..." name="annee" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" placeholder="Carburant..." name="carburant" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="text" placeholder="Couleur..." name="couleur" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="number" placeholder="Prix Par Jour En centimes..." name="prix_jour_centimes" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <input type="number" placeholder="Kilometrage..." name="kilometrage" class="px-2 w-full h-10 border-2 rounded-sm shadow-sm border-cyan-400">
                <div class="flex gap-4 justify-center items-center">
                    <button type="button" id="annulerBtnV" class="border-2 p-2 mt-4 border-amber-700 rounded-sm hover:cursor-pointer hover:bg-gray-400">Annuler</button>
                    <button type="submit" id="submitBtnV" class="border p-2 mt-4 bg-amber-700 rounded-sm hover:cursor-pointer hover:bg-amber-800">Ajouter</button>
                </div>
            </form>
        </dialog>
    </main>
</body>
</html>