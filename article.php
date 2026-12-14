<?php

/**
 * CE FICHIER DOIT AFFICHER UN ARTICLE ET SES COMMENTAIRES !
 *
 * On récupère le paramètre "id" en GET et on vérifie son existence,
 * puis on récupère l'article et ses commentaires pour les afficher
 */

require_once('libraries/models/Model.php');
require_once('libraries/models/Article.php');
require_once('libraries/models/Comment.php');
require_once('libraries/utils.php');

/**
 * 1. Récupération du param "id" et vérification de celui-ci
 */
$article_id = null;

if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
    $article_id = $_GET['id'];
}

if (!$article_id) {
    die("Vous devez préciser un paramètre `id` dans l'URL !");
}

/**
 * 2. Récupération de l'article en question
 */
$articleModel = new Article();
$commentModel = new Comment();
$article = $articleModel->find($article_id);

if (!$article) {
    die("L'article $article_id n'existe pas !");
}

/**
 * 3. Récupération des commentaires de l'article en question
 */
$commentaires = $commentModel->findAllWithArticle($article_id);

/**
 * 4. On affiche
 */
$pageTitle = $article['title'];
render('articles/show', compact('pageTitle', 'article', 'commentaires', 'article_id'));
