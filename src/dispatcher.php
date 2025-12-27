<?php
const REDIRECT_PREFIX = 'redirect:';

function dispatch($routing, $action_url)
{
    if(!array_key_exists($action_url, $routing)) {
        echo "Nie znaleziono strony";
        return;
    }

    $controller_name = $routing[$action_url];
    $model = [];
    $view_name = $controller_name($model);
    build_response($view_name, $model);
}

function build_response($view, $model)
{
    if (strpos($view, REDIRECT_PREFIX) === 0) {
        $url = substr($view, strlen(REDIRECT_PREFIX));
        header("Location: " . $url);
        exit;
    } else if($view !== null) {
        render($view, $model);
    }
}

function render($view_name, $model)
{
    extract($model);
    include 'components/nav_bar_component.php';
    include 'views/' . $view_name . '.php';
}