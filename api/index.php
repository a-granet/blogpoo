<?php

/**
 * API JSON du blog
 *
 * Routes disponibles :
 * - GET /api/articles               : liste des articles
 * - GET /api/articles/{id}          : un article
 * - GET /api/articles/{id}/comments : les commentaires d'un article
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

// Découpage de l'URL : /blogpoo/api/articles/122
// => ['blogpoo', 'api', 'articles', '122']
$segments = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// GET /api/articles
if ($method === 'GET' && count($segments) === 3 && $segments[2] === 'articles') {
    echo json_encode($articleModel->findAll("created_at DESC"));
    exit;
}

// GET /api/articles/{id}
if ($method === 'GET' && count($segments) === 4 && $segments[2] === 'articles' && ctype_digit($segments[3])) {
    $article = $articleModel->find($segments[3]);

    if (!$article) {
        http_response_code(404);
        echo json_encode(['error' => 'Article not found']);
        exit;
    }

    echo json_encode($article);
    exit;
}

// GET /api/articles/{id}/comments
if ($method === 'GET' && count($segments) === 5 && $segments[2] === 'articles' && ctype_digit($segments[3]) && $segments[4] === 'comments') {
    $article = $articleModel->find($segments[3]);

    if (!$article) {
        http_response_code(404);
        echo json_encode(['error' => 'Article not found']);
        exit;
    }

    echo json_encode($commentModel->findAllWithArticle($segments[3]));
    exit;
}

// Aucune route ne correspond
http_response_code(404);
echo json_encode(['error' => 'Route not found']);
