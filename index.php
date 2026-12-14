<?php

/**
 * CE FICHIER A POUR BUT D'AFFICHER LA PAGE D'ACCUEIL !
 *
 * On récupère les articles du plus récent au plus ancien puis on les affiche
 */

require_once('libraries/models/Model.php');
require_once('libraries/models/Article.php');
require_once('libraries/utils.php');

/**
 * 1. Récupération des articles
 */
$model = new Article();
$articles = $model->findAll("created_at DESC");

/**
 * 2. Affichage
 */
$pageTitle = "Accueil";
render('articles/index', compact('pageTitle', 'articles'));
