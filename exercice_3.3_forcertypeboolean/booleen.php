<!--Forcer un type booléen
Objectif : Utiliser (bool) ou boolval()
Créez différentes variables contenant : une chaîne non vide, 0, 1, une
chaîne vide.
Transformez-les en booléen et affichez le résultat avec var_dump() .-->

<?php 

$variable1 = "";
$variable2 = 0;
$variable3 = 1;
$variable4 = "";

var_dump(boolval($variable1)) ;
var_dump(boolval($variable2)) ;
var_dump(boolval($variable3)) ;
var_dump(boolval($variable4)) ;


?>
