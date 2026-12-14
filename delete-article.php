<?php

/**
 * DANS CE FICHIER, ON CHERCHE A SUPPRIMER L'ARTICLE DONT L'ID EST PASSE EN GET
 *
 * On vérifie que le paramètre "id" est présent et que l'article existe,
 * puis on le supprime et on redirige vers la page d'accueil
 */

require_once('libraries/models/Model.php');
require_once('libraries/models/Article.php');
require_once('libraries/utils.php');

/**
 * 1. On vérifie que le GET possède bien un paramètre "id" (delete-article.php?id=202) et que c'est bien un nombre
 */
if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Ho ?! Tu n'as pas précisé l'id de l'article !");
}

$id = $_GET['id'];

/**
 * 2. Vérification que l'article existe bel et bien
 */
$model = new Article();
$article = $model->find($id);
if (!$article) {
    die("L'article $id n'existe pas, donc vous ne pouvez pas le supprimer !");
}

/**
 * 3. Réelle suppression de l'article
 */
$model->delete($id);

/**
 * 4. Redirection vers la page d'accueil
 */
redirect("index.php");
