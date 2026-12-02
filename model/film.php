<?php
class film {
    private $titre,$realisateur,$genre,$duree,$note;

    public function __construct($titre,$realisateur,$genre,$duree,$note){
        $this->titre=$titre;
        $this->realisateur=$realisateur;
        $this->genre=$genre;
        $this->durre=$duree;
        $this->note=$note;
    }

    public function __get($name)
    {
        return $this->$name;
    }
    public function __set($name, $value)
    {
        $this->$name=$value;
        return $this;
    }
}