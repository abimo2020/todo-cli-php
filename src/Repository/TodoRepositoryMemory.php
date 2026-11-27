<?php

declare(strict_types=1);

namespace App\Repository;

use App\Exception\TodoNotFoundException;
use App\Model\Todo;
use Override;

class TodoRepositoryMemory implements TodoRepository {
    /** @var Todo[] */
    private $todo = [];

    #[Override]
    public function getAll(): array
    {
        return array_values($this->todo);
    }
    #[Override]
    public function getById(int $id): Todo
    {
       return $this->todo[$id] ?? throw new TodoNotFoundException($id);
    }

    #[Override]
    public function save(Todo $todo): void
    {
        $this->todo[$todo->id]  = $todo;
    }

    #[Override]
    public function delete(int $id): void
    {
        $this->getById($id);
        unset($this->todo[$id]);
    }

    #[Override]
    public function generateID(): int
    {
        return $this->todo === [] ? 1 : max(array_keys($this->todo)) +1;
    }
}