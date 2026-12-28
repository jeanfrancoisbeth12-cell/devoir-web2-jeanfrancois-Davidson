
<?php
require_once __DIR__ . '/Livre.php';

class Bibliotheque{

private $fichier;


public function __construct($fichier)
{
    $this->fichier = $fichier;

}


public function lister()
{
$contenu = file_get_contents($this->fichier);
$donnees = json_decode($contenu, true);


$livres = [];
foreach ($donnees as $livre) {
    $livres[] = new Livre($livre['id'], $livre['titre'], $livre['auteur'], $livre['annee']);
}

return $livres;


}

public function ajouter($titre, $auteur, $annee)
{
    $contenu = file_get_contents($this->fichier);
    $donnees = json_decode($contenu, true);

    $id = max(array_column($donnees, 'id')) + 1;

    $donnees[] = [
        'id' => $id,
        'titre' => $titre,
        'auteur' => $auteur,
        'annee' => (int) $annee,
    ];

    file_put_contents($this->fichier, json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}


public function supprimer($id){

    $contenu = file_get_contents($this->fichier);
    $donnees = json_decode($contenu, true);

    $restants = [];
    foreach ($donnees as $livre) {
        if ($livre['id'] != $id) {
            $restants[] = $livre;
        }
    }
file_put_contents($this->fichier, json_encode($restants, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

}



?>