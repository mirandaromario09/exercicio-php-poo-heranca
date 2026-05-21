<?php

class Ranger
{

    public $nome;
    public $vida;
    public $dano;

    public function __construct($nome, $vida, $dano)
    {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->dano = $dano;
    }

    public function atacar($alvo)
    {
        $alvo->receberDano($this->dano);
        echo $this->nome . " atacou.<br>";
    }

    public function receberDano($dano)
    {
        $this->vida -= $dano;
        if ($this->vida <= 0) {
            echo $this->nome . " morreu!<br>";
            exit;
        }
    }

    public function checarVida()
    {
        echo $this->nome . " ficou com " . $this->vida . " de vida!<br>";
    }
}


class Pathfinder extends Ranger
{
    public function usarFlask()  //o flask tem uma cura fixa de 20 de life, caso esteja low life, essa cura passa a ser o dobro, 40 de life
    {
        if ($this->vida < 50){
        $this->vida += 40;
        echo $this->nome . " Usou lowlife/flask!<br>";
        } else {
            $this->vida += 20;
            echo $this->nome . " Usou flask!<br>";
        }
    }
}

class Deadeye extends Ranger
{
    public function temporalRift($alvo) //temporal rift volta no tempo alguns segundos, possibilitando negar o dano sofrido
    {
        $this->vida += $alvo->dano;
        echo $this->nome . " usou temporal rift<br>";
    }
}


$pathfinder = new Pathfinder("Romário", 100, 90);
$deadeye = new Deadeye("Lucas", 100, 80);

$pathfinder->atacar($deadeye);
$deadeye->checarVida();

$deadeye->temporalRift($pathfinder);
$deadeye->checarVida();

$deadeye->atacar($pathfinder);
$pathfinder->checarVida();

$pathfinder->usarFlask();
$pathfinder->checarVida();









