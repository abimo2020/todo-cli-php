<?php

declare(strict_types=1);

require(__DIR__ . "/../vendor/autoload.php");

use App\Exception\TodoException;
use App\Exception\TodoInvalidTitleException;
use App\Exception\TodoNotFoundException;
use App\Repository\TodoRepository;
use App\Repository\TodoRepositoryJson;
use App\Model\Todo;
use App\Repository\TodoRepositoryMemory;

function printAll(TodoRepository $repo) : void {
    foreach($repo->getAll() as $todo) {
        echo $todo . PHP_EOL;
    }
}

$file = __DIR__ . "/../data/test.json";
@unlink($file);

$repo = new TodoRepositoryJson($file);

$repo->save(new Todo($repo->generateID(),"Test1"));
$repo->save(new Todo($repo->generateID(),"Test2"));
$repo->save(new Todo($repo->generateID(),"Test3"));

printAll($repo);

$repo->delete(1);
$new = new Todo($repo->generateID(), "Baru");
$repo->save($new);

echo "id baru {$new->id}" . PHP_EOL;

$todo = $repo->getById(2);
$todo->markDone();
$repo->save($todo);
printAll($repo);

try {
    $repo->getById(100);
}catch(TodoNotFoundException $e){
    echo $e->getMessage() . PHP_EOL;
}

try{
    $repo->delete(99);;
}catch(TodoException $e){
    echo $e->getMessage() . PHP_EOL;
}

$repo2 = new TodoRepositoryJson($file);
echo count($repo2->getAll()) . "todo terbaca dari file" . PHP_EOL;

$repoMemo = new TodoRepositoryMemory();

$repoMemo->save(new Todo(1,"teete"));

printAll($repoMemo);