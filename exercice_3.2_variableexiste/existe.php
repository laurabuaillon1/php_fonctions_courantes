<!-- Tester si une variable existe
Objectif : Utiliser isset()
Ne créez pas la variable $nom .
Testez si $nom est définie.
Affichez un message selon le cas-->

<?php 
if(isset($nom)){
    echo "variable existe";
}else{
    echo "OOOPPS variable qui n'existe pas";
}
?>