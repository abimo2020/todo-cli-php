<?php

declare(strict_types =1);

namespace App\Console;

use App\Exception\TodoException;
use App\Services\TodoService;

class Menu {
    public function __construct(
        private TodoService $service,
    ){}

    public function run() : void {
        while(true) {
            $this->showMenu();

            $selectedMenu = trim((string) readline("Pilih menu: "));

            if($selectedMenu === "0") {
                echo "Sampai jumpa!" . PHP_EOL;
                return;
            }

            try {
                match($selectedMenu){
                    "1" => $this->showTodo(),
                    "2" => $this->addTodo(),
                    "3" => $this->delete(),
                    "4" => $this->markDone(),
                    default => $this->invalidMenu(),
                };
            }catch(TodoException $e) {
                echo "Error: " . $e->getMessage() . PHP_EOL;
            }
        }
    }

    private function showMenu() : void {
        echo PHP_EOL . "==== TODO LIST ====" . PHP_EOL;
        echo "1. Tampilkan Todo" . PHP_EOL;
        echo "2. Tambah Todo" . PHP_EOL;
        echo "3. Hapus Todo" . PHP_EOL;
        echo "4. Tandai selesai" . PHP_EOL;
        echo "0. Keluar" . PHP_EOL;
    }

    private function showTodo() : void {
        $todos = $this->service->getAll();

        if ($todos === []) {
            echo "Belum ada Todo." . PHP_EOL;
            return;
        }

        foreach($todos as $todo) {
            echo $todo . PHP_EOL;
        }

        $summary = $this->service->summary();
        echo "{$summary['done']} dari {$summary['total']} todo selesai." . PHP_EOL;
    }

    private function addTodo() : void {
        $title = (string) readline("Masukkan judul: ");
        $todo = $this->service->save($title);
        echo "Todo {$todo->id} ditambahkan." . PHP_EOL;
    }

    private function delete() : void {
        $id = $this->getId("Id todo yang dihapus: ");
        $this->service->delete($id);

        echo "Todo $id telah dihapus." . PHP_EOL;
    }

    private function markDone() : void {
        $id = $this->getId("Id todo yang selesai: ");
        $todo = $this->service->done($id);

        echo "Selesai: $todo" . PHP_EOL;
    }

    private function invalidMenu() : void {
        echo "Pilihan tidak valid, coba lagi." . PHP_EOL;
    }

    private function getId(string $message) : int {
        $input = trim((string) readline($message));
        if(!ctype_digit($input)){
            throw new TodoException("Id harus berupa angka.");
        }
        return (int) $input;
    }
}