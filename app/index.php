<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');
const NB_ALLUMETTES = 21;


for ($i = 0; $i < NB_ALLUMETTES; $i++) {
        echo "il y a " . NB_ALLUMETTES . " allumettes";
}


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $take =htmlspecialchars($_POST["$value"] ?? "0");
}

Au premier affichage de la page, dessinez les 21 allumettes avec une boucle, et écrivez leur nombre.


echo $page->render();

Ajoutez un formulaire qui envoie en POST le nombre d'allumettes retirées (take) et le nombre d'allumettes restantes (remaining, dans un champ caché).
Quand le formulaire est envoyé, recalculez le nombre d'allumettes restantes et redessinez-les.