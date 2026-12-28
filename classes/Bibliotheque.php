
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

}


?>