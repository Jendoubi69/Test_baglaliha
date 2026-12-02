<?php
class film {
    private $id,$titre,$realisateur,$genre,$duree,$note;

    public function __construct($id,$titre,$realisateur,$genre,$duree,$note){
        $this->id=$id;
        $this->titre=$titre;
        $this->realisateur=$realisateur;
        $this->genre=$genre;
        $this->duree=$duree;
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