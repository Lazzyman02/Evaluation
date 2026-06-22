<?php
namespace App\Core;

abstract class Controller {
    protected function render($view, $data = []) {
        extract($data);
        // Utilisation des partials selon la structure fournie
        require_once PATH_ROOT . '/../../Pages/layout/header.partial.php';
        require_once PATH_ROOT . '/../../Pages/layout/nav.partial.php';
        require_once PATH_ROOT . "/../../Pages/$view.php";
        require_once PATH_ROOT . '/../../Pages/layout/footer.partial.php';
    }

    protected function redirect($url) {
        header("Location: $url");
        exit();
    }
}