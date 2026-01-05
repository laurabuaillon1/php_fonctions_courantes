<!--Remplacer un mot
Objectif : Utiliser str_replace()
Dans la variable $phrase , remplacez le mot "difficile" par "facile" et affichez le
résultat.-->

<?php 

$phrase = "voici une phrase difficile";
$nouvellephrase = str_replace("difficile", "facile",$phrase);

echo $nouvellephrase;


?>

