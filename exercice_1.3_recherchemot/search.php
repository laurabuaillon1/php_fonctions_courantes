<!--Rechercher un mot
Objectif : Utiliser strpos()
Créez une variable $phrase contenant une phrase avec plusieurs mots.
Recherchez si le mot "PHP" est présent dans la phrase.
Affichez la position si trouvé, ou un message s'il n'est pas trouvé.-->


<?php 

$phrase= "une phrase avec  mots PHP ";
$position = strpos($phrase, "PHP");
echo $position;

$phrase= "une phrase sans mots PHP ";
$position = strpos($phrase, "PHP");
echo "pas de mot PHP";


?>