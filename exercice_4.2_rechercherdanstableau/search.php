<!-- Rechercher dans un tableau
Objectif : Utiliser in_array()
Vérifiez si le prénom "Marie" est présent dans le tableau.
Affichez un message selon le cas.-->

<?php 

$tableau = ["chloé","laura","bastien","lucas"];
if(in_array("Marie",$tableau)){
    echo "marie est dans le tableau";
}else{
    echo "Oupps marie n'est pas dans le tableau";
}


?>
