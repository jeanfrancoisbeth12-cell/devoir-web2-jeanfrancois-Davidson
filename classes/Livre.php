<?php

class Livre{
private  $id;

private  $titre;

private  $auteur;

private  $annee;


public function __construct( $id ,  $titre,  $auteur,  $annee)
{
$this->id=$id;

$this->titre=$titre;

$this->auteur=$auteur;

$this->annee=$annee;

}

public function getId()
{
    return $this->id;
}

public function getTitre()
{
    return $this->titre;
}

public function getAuteur()
{
    return $this->auteur;
}

public function getannee()
{
    return $this->annee;
}


}



?>