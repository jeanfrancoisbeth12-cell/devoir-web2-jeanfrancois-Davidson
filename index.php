<?PHP

require_once __DIR__ . '/classes/Bibliotheque.php';

$bibliotheque = new Bibliotheque(__DIR__ . '/data/livres.json');

$erreur ='';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titre = trim($_POST['titre']);
  $auteur = trim($_POST['auteur']);
   $annee = trim($_POST['annee']);
   
    if($titre === '' ||$auteur === ''  ||$annee === '' ){
      $erreur = 'Tous les champs sont obligatoires.';
      
    }elseif(!is_numeric($annee)){
      $erreur = 'Lannee doit etre un nombre san entiere';
    } else{
      $bibliotheque->ajouter($titre,$auteur,$annee);
      header('Location: index.php');
      exit;
    }

      if (isset($_POST['supprimer'])) {
      $bibliotheque->supprimer($_POST['supprimer']);
      header('Location: index.php');
      exit;
  }
    
}





$livres = $bibliotheque->lister();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bibliothèque</title>
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
  

<h1>Bibliothèque</h1>

<p><?= htmlspecialchars($erreur) ?></p>

<form method="post">
  
  <input type="text" name="titre" placeholder="Titre">
  <input type="text" name="auteur" placeholder="Auteur">
  <input type="text" name="annee" placeholder="Année">
  <button type="submit">Ajouter</button>
</form>




<table>
<table>
  <tr>
    <th>Id</th>
    <th>Titre</th>
    <th>Auteur</th>
    <th>Annee </th>
  </tr>

    <?php foreach ($livres as $livre): ?>
    <tr>
      <td><?= htmlspecialchars($livre->getId()) ?></td>
      <td><?= htmlspecialchars($livre->getTitre()) ?></td>
      <td><?= htmlspecialchars($livre->getAuteur()) ?></td>
      <td><?= htmlspecialchars($livre->getAnnee()) ?></td>
    </tr>

<td>
  <form method="post">
    <input type="hidden" name="supprimer" value="<?= htmlspecialchars($livre->getId()) ?>">
    <button type="submit">Supprimer</button>
  </form>
</td>



  <?php endforeach; ?>

</table>
</form>
  
</body>
</html>


