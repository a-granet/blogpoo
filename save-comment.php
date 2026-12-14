<?php

/**
 * CE FICHIER DOIT ENREGISTRER UN NOUVEAU COMMENTAIRE ET REDIRIGER SUR L'ARTICLE !
 *
 * On vérifie que toutes les informations ont été entrées dans le formulaire,
 * que l'article commenté existe, puis on enregistre le commentaire
 * et on redirige l'utilisateur vers l'article
 */

require_once('libraries/models/Model.php');
require_once('libraries/models/Article.php');
require_once('libraries/models/Comment.php');
require_once('libraries/utils.php');

/**
 * 1. On vérifie que les données ont bien été envoyées en POST
 */
$author = null;
if (!empty($_POST['author'])) {
    $author = $_POST['author'];
}

$content = null;
if (!empty($_POST['content'])) {
    // On fait quand même attention à ce que l'utilisateur n'essaye pas des balises html dans son commentaire
    $content = htmlspecialchars($_POST['content']);
}

$article_id = null;
if (!empty($_POST['article_id']) && ctype_digit($_POST['article_id'])) {
    $article_id = $_POST['article_id'];
}

// Si il n'y a pas d'auteur OU qu'il n'y a pas de contenu OU qu'il n'y a pas d'identifiant d'article
if (!$author || !$article_id || !$content) {
    die("Votre formulaire a été mal rempli !");
}

/**
 * 2. Vérification que l'id de l'article pointe bien vers un article qui existe
 */
$articleModel = new Article();
$commentModel = new Comment();
$article = $articleModel->find($article_id);

if (!$article) {
    die("Attention ! L'article $article_id n'existe pas !");
}

/**
 * 3. Insertion du commentaire
 */
$commentModel->insert($author, $content, $article_id);

/**
 * 4. Redirection vers l'article en question
 */
redirect('article.php?id=' . $article_id);
