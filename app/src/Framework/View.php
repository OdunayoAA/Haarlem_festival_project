<?php
namespace App\Framework;

final class View
{
    public static function render(string $path, array $data, array $viewBag = []): void
    {
        $file = __DIR__ . '/../Views/' . $path . '.php';

        if (!file_exists($file)) {
            throw new \Exception("View not found: $file");
        }

        $ViewBag = $viewBag;
        extract($data, EXTR_SKIP);

        require $file;
    }
}
