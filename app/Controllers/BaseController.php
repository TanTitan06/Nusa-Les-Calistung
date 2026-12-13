<?php

abstract class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__) . '/Views/' . $view . '.php';
    }

    protected function denganDatabase(callable $aksi): void
    {
        $database = null;
        try {
            $database = new Database();
            $aksi($database->getConnection());
        } finally {
            if ($database !== null) {
                $database->close();
            }
        }
    }
}
