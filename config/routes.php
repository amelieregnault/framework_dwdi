<?php

$router = new Framework\Router();
$router->add("/login", ["controller" => "login", "action" => "index"]);
$router->add("/login/check", ["controller" => "login", "action" => "check", "method"=>"post"]);
$router->add("/{controller}/{id:\d+}/destroy", ["action" => "destroy", "method"=>"post", "middleware" => "login"]);
$router->add("/{controller}/{id:\d+}/{action}", ["middleware" => "login"]);
$router->add("/{controller}/{action}", ["middleware" => "login"]    );

$router->add("/", ["controller" => "home", "action" => "index"]);

return $router;