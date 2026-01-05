<!--Ajouter et supprimer
Objectif : Utiliser array_push() et array_pop()
Ajoutez un prénom à la fin du tableau.
Supprimez le dernier prénom ajouté.-->

<?php 

$tableau = ["cookies","nutella"];
print_r($tableau);

array_push($tableau,"katia");
print_r($tableau);


array_pop($tableau);
print_r($tableau);


// $tableau = ["cookies","nutella"];
// echo "avant : ";
// print_r($tableau);
// echo "<br>";

// array_push($tableau,"katia");
// echo "après ajout : ";
// print_r($tableau);
// echo "<br>";

// array_pop($tableau);
// echo "après suppression ; ";
// print_r($tableau);

?>

