<?php

/**
 * API JSON du blog
 *
 * Routes disponibles :
 * - GET /api/index.php/articles : liste des articles
 */

header('Content-Type: application/json');

require_once('../libraries/database.php');
require_once('../libraries/models/Model.php');
require_once('../libraries/models/Article.php');
require_once('../libraries/models/Comment.php');

$articleModel = new Article();
$commentModel = new Comment();

// Méthode HTTP utilisée (GET, POST, ...)
$method = $_SERVER['REQUEST_METHOD'];

// Découpage de l'URL : /blogpoo/api/index.php/articles
// => ['blogpoo', 'api', 'index.php', 'articles']
$segments = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// GET /api/index.php/articles
if ($method === 'GET' && $segments[3] === 'articles' && count($segments) === 4) {
    echo json_encode($articleModel->findAll("created_at DESC"));
    exit;
}
