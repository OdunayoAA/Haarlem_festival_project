<?php
namespace App\Framework;

final class TempData
{
    public static function set(string $k, string $v): void { $_SESSION['_t'][$k] = $v; }
    public static function get(string $k): ?string { $v = $_SESSION['_t'][$k] ?? null; unset($_SESSION['_t'][$k]); return $v; }
}
