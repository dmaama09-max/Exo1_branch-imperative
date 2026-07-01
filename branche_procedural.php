<?php
$categories = [

   0 =>      [
            "code" => "coo0",
            "nom" => "categorie0",
            "produits" => [
                  0 => [
                    "nom" => "produit1",
                    "reference" => "ref1",
                    "prix" => 3000,
                    "quantite" => 5 
                  ],
                  1 => [
                    "nom" => "produit2",
                    "reference" => "ref2",
                    "prix" => 2000,
                    "quantite" => 3 
                  ]
            ]
         ],
   1 =>      [
            "code" => "coo1",
            "nom" => "categorie1",
            "produits" => []
         ]
];

function saisieChaine(string $message): string {
    return readline($message);
}

function champObligatoire(string $value, string $message): bool {
    if (empty($value)) {
        echo $message . "\n";
        return false;
    }
    return true;
}

function rechercheCategorieParCle(array $categories, string $key, string $value): ?int {
    foreach ($categories as $index => $categorie) {
        if ($categorie[$key] === $value) {
            return $index;
        }
    }
    return null;
}


function ajouterProduit(array &$categories): void {

    $code = saisieChaine("Entrez le code de la catégorie : ");

    $index = rechercheCategorieParCle($categories, "code", $code);

    if ($index === null) {
        echo "Catégorie introuvable\n";
        return;
    }

    // saisie du produit
        $nom = saisieChaine("Nom produit : ");
        $reference = saisieChaine("Référence : ");
        $prix = (int) saisieChaine("Prix : ");
        $quantite = (int) saisieChaine("Quantité : ");

    // création produit
        $produit = [
            "nom" => $nom,
            "reference" => $reference,
            "prix" => $prix,
            "quantite" => $quantite
        ];

    // ajout dans la bonne catégorie
        $categories[$index]["produits"][] = $produit;

        echo "Produit ajouté avec succès\n";
    }
    
    ajouterProduit($categories);



    function ajouterCategorieAvecProduits(array &$categories): void {

    // CATÉGORIE

    $code = saisieChaine("Code catégorie : ");
    $indexCode = rechercheCategorieParCle($categories, "code", $code);

    if ($indexCode !== null) {
        echo "Code déjà utilisé\n";
        return;
    }

    if (!champObligatoire($code, "Code obligatoire")) {
        return;
    }

    $nom = saisieChaine("Nom catégorie : ");
    $indexNom = rechercheCategorieParCle($categories, "nom", $nom);

    if ($indexNom !== null) {
        echo "Nom déjà utilisé\n";
        return;
    }

    if (!champObligatoire($nom, "Nom obligatoire")) {
        return;
    }

    //  PRODUITS 

    $produits = [];

    do {

        $nomProduit = saisieChaine("Nom produit : ");
        if (!champObligatoire($nomProduit, "Nom produit obligatoire")) {
            continue;
        }

        $reference = saisieChaine("Référence : ");

        // validation référence unique d
        $refExiste = false;
        foreach ($produits as $p) {
            if ($p["reference"] === $reference) {
                $refExiste = true;
                break;
            }
        }

        if ($refExiste) {
            echo "Référence déjà utilisée\n";
            continue;
        }

        if (!champObligatoire($reference, "Référence obligatoire")) {
            continue;
        }

        $prix = (int) saisieChaine("Prix : ");
        $quantite = (int) saisieChaine("Quantité : ");

        if ($prix <= 0 || $quantite <= 0) {
            echo "Prix et quantité doivent être > 0\n";
            continue;
        }

        $produits[] = [
            "nom" => $nomProduit,
            "reference" => $reference,
            "prix" => $prix,
            "quantite" => $quantite
        ];

        $choix = strtolower(saisieChaine("Ajouter un autre produit ? (oui/non) "));

    } while ($choix === "oui");

    //  AJOUT FINAL 

    $categories[] = [
        "code" => $code,
        "nom" => $nom,
        "produits" => $produits
    ];

    echo "Catégorie ajoutée avec succès\n";
}