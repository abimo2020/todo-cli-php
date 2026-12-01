<?php

declare(strict_types=1);

require(__DIR__ . "/../vendor/autoload.php");

use App\Console\Menu;
use App\Repository\TodoRepositoryJson;
use App\Services\TodoService;

$repository = new TodoRepositoryJson(__DIR__ . "/../data/todos.json");
$service = new TodoService($repository);
$menu = new Menu($service);

$menu->run();