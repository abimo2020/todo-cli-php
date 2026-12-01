<?php 

declare(strict_types=1);

namespace App\Services;

use App\Repository\TodoRepository;
use App\Model\Todo;

class TodoService{
    public function __construct(
        private TodoRepository $repo,
    ){}

    /** @return Todo[] */
    public function getAll() : array {
        return $this->repo->getAll();
    }

    public function save(string $title) : Todo{
        $todo = new Todo($this->repo->generateID(),$title);
        $this->repo->save($todo);
        return $todo;
    }

    public function done(int $id):Todo{
        $todo = $this->repo->getById($id);
        $todo->markDone();
        $this->repo->save($todo);
        return $todo;
    }
    
    public function delete(int $id) : void {
        $this->repo->delete($id);
    }

    public  function summary() : array {
        $todos = $this->repo->getAll();

        return [
            "total" => count($todos),
            "done" => count(array_filter($todos, fn($todo) => $todo->isDone() ))
        ];
    }
}