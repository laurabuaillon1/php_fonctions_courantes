<!--Trier un tableau
Objectif : Utiliser sort()
Créez un tableau avec plusieurs prénoms.
Triez le tableau dans l’ordre alphabétique.
Affichez le tableau trié avec print_r() dans une balise <pre> .-->


<?php 

$tableau = ["chloé","laura","bastien","lucas"];
sort($tableau);
echo "<pre>";
print_r($tableau);
echo "</pre>";
?>

