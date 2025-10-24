<?php

class Vehicle
{

    private ?string $brand = null;
    private ?int $maxspeed = null;
    private ?string $color = null;


    public function __construct(string $brand, int $maxspeed, string $color)
    {
        $this->brand = $brand;
        $this->maxspeed = $maxspeed;
        $this->color = $color;
    }

    public function getSpeedmax()
    {
        return $this->maxspeed;
    }

    public function getBrand()
    {
        return $this->brand;
    }

    public function getColor()
    {
        return $this->color;
    }

    public function getAvance()
    {
        $vehicle = "le vehicule avance";
        return $vehicle;
    }

    public function getStop()
    {
        $vehicle = "le vehicule s'arrête";
        return $vehicle;
    }
}

//je declare une classe enfant en lui donnant Vehicle en parent
class Voiture extends Vehicle
{
    //je configure mes deux nouvelles proprietes
    private ?string $direction = null;
    private ?string $volant = null;

    //je configure les nouvelles variables dans construct de Voiture + je lui transmets
    //les propriétés de son parent
    public function __construct(string $brand, int $maxspeed, string $color, string $volant, string $direction)
    {
        // ::ce qui se passe à l'exterieur de la classe
        parent::__construct($brand, $maxspeed, $color);
        $this->volant = $volant;
        $this->direction = $direction;
    }
    public function getDirection()
    {
        return $this->direction;
    }
}



// $vehicle = new Vehicle(brand: 'Mercedes', maxspeed: 230, color: 'blue');

// var_dump($vehicle->getAvance());die;

$voiture = new Voiture('Nissan', 230, 'red', 'sport', 'direction assistée');

?>

<h1>
    <?php
    var_dump($voiture);
    ?>

</h1>