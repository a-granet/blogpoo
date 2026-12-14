<?php

/**
 * API JSON du blog
 *
 * Routes disponibles :
 * - GET /api/index.php/articles      : liste des articles
 * - GET /api/index.php/articles/{id} : un article
 * - GET /api/index.php/articles/{id}/comments : les commentaires d'un article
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

// Découpage de l'URL : /blogpoo/api/index.php/articles/122
// => ['blogpoo', 'api', 'index.php', 'articles', '122']
$segments = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// GET /api/index.php/articles
if ($method === 'GET' && count($segments) === 4 && $segments[3] === 'articles') {
    echo json_encode($articleModel->findAll("created_at DESC"));
    exit;
}

// GET /api/index.php/articles/{id}
if ($method === 'GET' && count($segments) === 5 && $segments[3] === 'articles' && ctype_digit($segments[4])) {
    $article = $articleModel->find($segments[4]);

    if (!$article) {
        http_response_code(404);
        echo json_encode(['error' => 'Article not found']);
        exit;
    }

    echo json_encode($article);
    exit;
}

// GET /api/index.php/articles/{id}/comments
if ($method === 'GET' && count($segments) === 6 && $segments[3] === 'articles' && ctype_digit($segments[4]) && $segments[5] === 'comments') {
    $article = $articleModel->find($segments[4]);

    if (!$article) {
        http_response_code(404);
        echo json_encode(['error' => 'Article not found']);
        exit;
    }

    echo json_encode($commentModel->findAllWithArticle($segments[4]));
    exit;
}

// Aucune route ne correspond
http_response_code(404);
echo json_encode(['error' => 'Route not found']);
