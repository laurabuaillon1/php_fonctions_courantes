<!--Exercice 2.1 – Arrondi d’un nombre
Objectif : Utiliser round() , floor() , ceil()
Exercices PHP : Fonctions courantes 1
Créez une variable $nombre contenant une valeur décimale (ex. 3.75).
Affichez l'arrondi mathématique, l'arrondi inférieur et l'arrondi supérieur.-->


<?php 
$nombre = 3.75;
echo round($nombre);
echo floor($nombre);
echo ceil($nombre);
?>