<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

const NOMBRE_ALLUMETTES = 21;

function generateOption(int $selected = NOMBRE_ALLUMETTES): string
{
    foreach (range(0, 21) as $value) {
        echo $value;
    }
    return $optionSelect;
}

$selectedAttribute = ($selected === $value) ? "selected" : "";

$optionSelect .= <<<HTML

            <input type="hidden name "remaining" value = "$value" $selectedAttribute>$value</input>
        HTML;

echo $nbAllumettesRestantes = NOMBRE_ALLUMETTES - $take;


$optionSelect = generateOption($take);

$formulaire = <<<HTML
<form action="/" method="POST">
            <section>
                 <label class="sr-only" for="longueur">combien souhaitez vous prendre ? /label>
                    <select id="nombre d'allumettes" name="nombre d'allumettes">
                    
                    </select>
            </section>
</form>
HTML;


echo $formulaire;
echo $page->render();
