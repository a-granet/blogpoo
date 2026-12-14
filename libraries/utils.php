<?php

/**
 * Affiche un template à l'intérieur du layout
 *
 * @param string $path      Chemin du template dans le dossier templates, sans .html.php (ex : 'articles/show')
 * @param array  $variables Variables à rendre disponibles dans le template
 * @return void
 */
function render(string $path, array $variables = [])
{
    extract($variables);
    ob_start();
    require('templates/' . $path . '.html.php');
    $pageContent = ob_get_clean();

    require('templates/layout.html.php');
}
