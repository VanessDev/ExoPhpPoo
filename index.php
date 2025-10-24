<?php

   
class Book
{
    //property(private)
    private ?string $title = null;
    private ?string $author = null;
    private ?int $nbrepages = null;



    //construct

    public function __construct(string $title,string $author,int $nbrepages)
    {
      $this->title = $title;
      $this->author = $author;
      $this->nbrepages = $nbrepages;
      
    }

    //methodes (getter et setter)

    // je declare une public function avec setter pour modifier mon contenu 
public function setNbrpages($newNbrpages) {
    if($newNbrpages > 0){
    $this->nbrepages = $newNbrpages;
   }
}

// j'utilise get pour recuperer mon contenu
public function getNbrpages() {
return $this->nbrepages;
}

public function getDescription() {
$description = "le livre {$this->title} ecrit par {$this->author} comporte {$this->nbrepages}";
return $description;
}
}

$book1= new Book('Le Lion', 'Georges',89);

 var_dump($book1->getDescription());die;













