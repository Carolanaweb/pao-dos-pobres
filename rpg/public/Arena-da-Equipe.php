<?php

require_once __DIR__ . '/../autoload.php';

$steve = new Guerreiro("Capitão América", 100, "Guerreiro", "Artes Marciais", "Feitiços", "Traje de vingafor", "Escudo", "Panhead", 100);

$tony = new Cavaleiro("Homem de Ferro", 100, "Cavaleiro", "Tecnologia de ponta", "Ficar sem armadura", new Arma("MK-3", 100));

$natasha = new Ladino("Viúva Negra", 100, "Ladina", "Furtivas e de Espionagem", "Armas de fogo");

$stephen = new Mago("Dr. Estranho", 100, "Mago", "Controle do tempo", "Homem-aranha", 100);

$vingadores = new Equipe("Vingadores");

$vingadores->adiocionarPersonagem($steve);
$vingadores->adiocionarPersonagem($tony);
$vingadores->adiocionarPersonagem($natasha);
$vingadores->adiocionarPersonagem($stephen);

$vingadores->apresentar();

$caveiraVermelha = new Guerreiro("Caveira Vermelha", 100, "Guerreiro", "Artes Marciais", "Espelho", "Da Hydra", "Pistolas", "Nave", 150);

$loki = new Mago("Loki", 100, "Deus dO Trovão", "Controle Mnetal", "Hulk", 200);

$viloes = new Equipe("Vilões");
$viloes->adiocionarPersonagem($caveiraVermelha);
$viloes->adiocionarPersonagem($loki);

$viloes->apresentar();

$batalha = new Batalha($vingadores, $viloes);
$batalha->lutar();
$batalha->anunciarResultado();
