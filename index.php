<?php
//fonction qui charge les donnees depuis le fichier json
function getAllEtudiant(){
    $json=file_get_contents("data.json");
    $data = json_decode($json, true);
    return $data['etudiant'];
}
function getAllFormation(){
    $json=file_get_contents("data.json");
    $data = json_decode($json, true);
    return $data['formation'];
}
// fonction de SAUVEGARDE 
function sauvegarderEtudiant(array $etudiant) {
    $json = file_get_contents('data.json');
    $data = json_decode($json,true);
    $data['etudiant'] = $etudiant;
    file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
}
function sauvegarderFormation(array $formation) {
    $json = file_get_contents('data.json');
    $data = json_decode($json,true);
    $data['formation'] = $formation;
    file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
}
//fonction qui affiche un etudiant
function afficheUnEtudiant(array $etudiant):void{
    echo "=================================\n";
    echo "\tId: ".$etudiant['id']."\n";
    echo "\tNom: ".$etudiant['nom']."\n";
    echo "\tPrenom: ".$etudiant['prenom']."\n";
    echo "\tadresse: ".$etudiant['adresse']."\n";
    echo "\temail: ".$etudiant['email']."\n";
    echo "\ttelephone: ".$etudiant['telephone']."\n";
    echo "=================================\n";
}
//fonction qui affiche une formation
function afficheUneFormation(array $formation):void{
    echo "=================================\n";
    echo "\tId: ".$formation['id']."\n";
    echo "\tNom: ".$formation['titre']."\n";
    echo "\tPrenom: ".$formation['description']."\n";
    echo "=================================\n";
}
// fonction qui affiche tous les etudiants
function afficheTousEtudiants(array $etudiant):void{
    if (empty($etudiant)) {
        echo "Aucun etudiant enregistre \n";
        return;
    }
    foreach ($etudiant as $etu) {
        afficheUnEtudiant($etu);
    }
    
}
// fonction qui affiche tous les formations
function afficheTousFormations(array $formation):void{
    if (empty($formation)) {
        echo "Aucune formation enregistre \n";
        return;
    }
    foreach ($formation as $for) {
        afficheUneFormation($for);
    }
    
}
// function validation format Email
function validerEmail($email){
    $pattern = '/^[a-zA-Z0-9._%-]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,}$/';
    if (preg_match($pattern, $email)) {
        return true;
    } else {
        return false;
    }
}
// fonction validation email unique
function emailUnique(string $email, array $etudiant): bool{
    foreach ($etudiant as $etu) {
        if ($etu['email']===$email) return false;
    }
    return true;
}

// fonction qui saisie et retourne un etudiant
function saisirUnEtudiant(array $etudiant):array|null{
    echo "\n--- AJOUTER ETUDIANT ---\n";
    $nom = readline("Nom : ");
    $prenom = readline("Prenom : ");
    $adresse = readline("Adresse : ");
    $email = readline("Email : ");
    $telephone = readline("telephone : ");

    // champ obligatoire
    if (empty($nom)|| empty($prenom) || empty($adresse) || empty($email) || empty($telephone)) {
        echo "Erreur nom, prenom, adresse, email, telephone sont obligatoire \n";
        return null;
    }

    if (!validerEmail($email)) {
        echo "Erreur format email invalide \n";
        return null;
    }

    if (!emailUnique($email, $etudiant)) {
        echo "Erreur cet email est deja utilise par un autre etudiant";
        return null;
    }

    $newId = count($etudiant) > 0 ? end($etudiant)['id'] + 1 : 1 ;
    return [
        "id" => $newId,
        "nom" => $nom,
        "prenom" => $prenom,
        "adresse" => $adresse,
        "email" => $email,
        "telephone" => $telephone
    ];
    echo "Succes etudiant cree avec succes";
    
}
// fonction qui saisie et retourne une formation
function saisirUneFormation(array $formation):array|null{
    echo "\n--- AJOUTER Formation ---\n";
    $titre = readline("Titre : ");
    $description = readline("Description : ");

    // champ obligatoire
    if (empty($titre)) {
        echo "Erreur titre est obligatoire \n";
        return null;
    }

    $newId = count($formation) > 0 ? end($formation)['id'] + 1 : 1 ;
    return [
        "id" => $newId,
        "titre" => $titre,
        "description" => $description,
    ];
    echo "Succes formation crée avec succés";
    
}

// fonction modifier un etudiant
function modifierEtudiant(array &$etudiant):void{
    echo "\n--- MODIFIER UN ETUDIANT ---\n";
    $id = (int)readline("ID de l'etudiant a modifier : ");
    foreach ($etudiant as &$etu) {
        if ($etu['id'] === $id) {
            $nm = readline("Nouveau nom[{$etu['nom']}] : ");
            $pm = readline("Nouveau prenom[{$etu['prenom']}] : ");
            $ad = readline("Nouneau adresse[{$etu['adresse']}] : ");
            $em = readline("Nouveau email[{$etu['email']}] : ");
            $tel = readline("Nouveau telephone[{$etu['telephone']}] : ");

            if (!empty($nm)) $etu['nom'] = $nm ;
            if (!empty($pm)) $etu['prenom'] = $pm;
            if (!empty($ad)) $etu['adresse'] = $ad;
            if (!empty($em)) {
                if (!validerEmail($em)) {
                    echo "Erreur format email invalide";
                } else {
                    $etu['email'] = $em;
                }
            }
            if (!empty($tel)) $etu['telephone'] = $tel;

            echo "Succes mise a jour effectuee \n";
            return;
        }
    }
    echo "Erreur ID introuvable \n";
}
// fonction modifier une formation
function modifierFormation(array &$formation):void{
    echo "\n--- MODIFIER UNE FORMATION ---\n";
    $id = (int)readline("ID de la formation a modifier : ");
    foreach ($formation as &$for) {
        if ($for['id'] === $id) {
            $ntitre = readline("Nouveau titre[{$for['titre']}] : ");
            $ndescription = readline("Nouveau description[{$for['description']}] : ");

            if (!empty($ntitre)) $for['titre'] = $ntitre ;
            if (!empty($ndescription)) $for['description'] = $ndescription;
            
            echo "Succes mise a jour effectuee \n";
            return;
        }
    }
    echo "Erreur ID introuvable \n";
}
// fonction supprimer un etudiant
function supprimerEtudiant(array &$etudiant):void{
    echo "\n--- SUPPRIMER UN ETUDIANT ---\n";
    $id = (int)readline("ID de l'etudiant a supprimer : ");
    foreach ($etudiant as $key => $etu){
        if ($etu['id'] === $id) {
            $conf = readline("Confirmer la suppression de {$etu['nom']} {$etu['prenom']} ? (oui/non) : ");
            if (strtolower($conf) === 'oui') {
                unset($etudiant[$key]);
                $etudiant = array_values($etudiant);
                echo "Succes etudiant supprimer \n";
            }
            return;
        }
    }
    echo "Erreur ID introuvable\n";
}
// fonction supprimer une formation
function supprimerFormation(array &$formation):void{
    echo "\n--- SUPPRIMER UNE FORMATION ---\n";
    $id = (int)readline("ID de la formation a supprimer : ");
    foreach ($formation as $key => $for){
        if ($for['id'] === $id) {
            $conf = readline("Confirmer la suppression de {$for['titre']} {$for['description']} ? (oui/non) : ");
            if (strtolower($conf) === 'oui') {
                unset($formation[$key]);
                $formation = array_values($formation);
                echo "Succes formation supprimer \n";
            }
            return;
        }
    }
    echo "Erreur ID introuvable\n";
}

function ajouterEtudiant($nouvelEtudiant): void {
    // Lire TOUT le fichier (etudiants + formations)
    $json = file_get_contents('data.json');
    $data = json_decode($json, true);
    // Ajouter le nouvel étudiant dans la bonne section
    $data['etudiant'][] = $nouvelEtudiant;
    // Sauvegarder l'ensemble
    file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "Succès : Étudiant enregistré \n";
}

function ajouterFormation(array $nouvelFormation): void {
    // Lire TOUT le fichier (etudiants + formations)
    $json = file_get_contents('data.json');
    $data = json_decode($json, true);
    // Ajouter le nouvel étudiant dans la bonne section
    $data['formation'][] = $nouvelFormation;
    // Sauvegarder l'ensemble
    file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "Succès : Formation enregistrée \n";
}

function menuEtudiant():void{
    echo "\n === A: GESTION  ETUDIANT ==== \n";
    echo "1. Lister les etudiants \n";
    echo "2. Ajouter un etudiant \n";
    echo "3. Modifier un etudiant \n";
    echo "4. Supprimer un etudiant \n";
    echo "5. Retour au menu principal \n";
}
function menuFormation():void{
    echo "\n === A: GESTION  FORMATION ==== \n";
    echo "1. Lister les formations \n";
    echo "2. Ajouter une formation \n";
    echo "3. Modifier une formation \n";
    echo "4. Supprimer une formation \n";
    echo "5. Retour au menu principal \n";
}
function gererMenuEtudiant(){
    do {
        menuEtudiant();
        $choix = readline("Votre choix : ");
        $all = getAllEtudiant();
        switch ($choix) {
            case 1:
                echo "\nLister les étudiants \n";
                afficheTousEtudiants($all);
                break;
            case 2:
                echo "Ajouter un étudiant \n";
                $nouveau=saisirUnEtudiant($all);
                if ($nouveau !== null) {
                    ajouterEtudiant($nouveau);
                }
                break;
            case 3:
                echo "Modifier un étudiant \n";
                modifierEtudiant($all);
                sauvegarderEtudiant($all);
                break;
            case 4:
                echo "Supprimer un etudiant \n";
                supprimerEtudiant($all);
                sauvegarderEtudiant($all);
                break;
            case 5:
                return;
                break;
            default:
                echo "Choix incorrect \n";
                break;
        }
    } while ($choix != 5);   
}

function gererMenuFormation(){
    do {
        menuFormation();
        $choix = readline("Votre choix : ");
        $all = getAllFormation();
        switch ($choix) {
            case 1:
                echo "\nLister les formations \n";
                afficheTousFormations($all);
                break;
            case 2:
                echo "Ajouter une formation \n";
                $nouveau=saisirUneFormation($all);
                if ($nouveau !== null) {
                    ajouterFormation($nouveau);
                }
                break;
            case 3:
                echo "Modifier une formation \n";
                modifierFormation($all);
                sauvegarderFormation($all);
                break;
            case 4:
                echo "Supprimer une formation \n";
                supprimerFormation($all);
                sauvegarderFormation($all);
                break;
            case 5:
                return;
                break;
            default:
                echo "Choix incorrect \n";
                break;
        }
    } while ($choix != 5);   
}

while (true) {
    echo "\n ===================================\n";
    echo "      GESTION INSCRIPTION     \n";
    echo "\n ===================================\n";
    echo "A. Gestion Etudiant\n";
    echo "B. Gestion Formation\n";
    echo "C. Quitter\n";

    $choixPrincipal = strtoupper(readline("Votre choix : "));
    if ($choixPrincipal === 'A') {
        gererMenuEtudiant();
    }
    elseif ($choixPrincipal === 'B') {
        gererMenuFormation();
    }
    elseif ($choixPrincipal === 'C') {
        echo "Au revour \n";
        return;
    }
    else {
        echo "choix invalide\n";
    }
}