<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

const NOMBRE_ALLUMETTES = 21;
$nbAllumettes = 0;
$take = 0;
$nbAllumettesRestantes = 0;
$optionSelect = "";
$take = NOMBRE_ALLUMETTES;

function generateOption(int $selected = NOMBRE_ALLUMETTES): string
{
    foreach (range(0, 21) as $value) {

        $selectedAttribute = ($selected === $value) ? "selected" : "";

        $optionSelect .= <<<HTML

            <input type="hidden name "remaining" value = "$value" $selectedAttribute>$value</input>
        HTML;
    }
    return $optionSelect;
}

echo $nbAllumettesRestantes = NOMBRE_ALLUMETTES - $take;


$take = generateOption($take);

$formulaire = <<<HTML
<form action="/" method="POST">
            <section>
                <h2>nombre d'allumettes à prendre</h2>
                    <select id="nombre d'allumettes" name="nombre d'allumettes">
                        $take
                    </select>
            </section>
</form>
HTML;


echo $formulaire;
