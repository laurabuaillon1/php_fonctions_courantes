<!--Exercice 2.3 – Formater un prix
Objectif : Utiliser number_format()
Créez une variable contenant un prix avec des décimales.
Affichez le prix au format : 1 234,56 (utilisez une virgule comme séparateur
décimal et un espace pour les milliers).-->

<?php 
$prix = 1234.5625;
echo number_format($prix, 2,","," ");
?>
