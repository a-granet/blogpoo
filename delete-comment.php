<?php

/**
 * DANS CE FICHIER ON CHERCHE A SUPPRIMER LE COMMENTAIRE DONT L'ID EST PASSE EN PARAMETRE GET !
 *
 * On vérifie que le paramètre "id" est présent et qu'il correspond à un commentaire existant,
 * puis on le supprime et on redirige vers l'article
 */

require_once('libraries/models/Model.php');
require_once('libraries/models/Comment.php');
require_once('libraries/utils.php');

/**
 * 1. Récupération du paramètre "id" en GET
 */
if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Ho ! Fallait préciser le paramètre id en GET !");
}

$id = $_GET['id'];

/**
 * 2. Vérification de l'existence du commentaire
 */
$model = new Comment();
$commentaire = $model->find($id);
if (!$commentaire) {
    die("Aucun commentaire n'a l'identifiant $id !");
}

/**
 * 3. Suppression réelle du commentaire
 * On récupère l'identifiant de l'article avant de supprimer le commentaire
 */
$article_id = $commentaire['article_id'];

$model->delete($id);

/**
 * 4. Redirection vers l'article en question
 */
redirect("article.php?id=" . $article_id);
