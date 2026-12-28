<?PHP

require_once __DIR__ . '/classes/Bibliotheque.php';

$bibliotheque = new Bibliotheque(__DIR__ . '/data/livres.json');

$livres = $bibliotheque->lister();

  print_r($livres);


