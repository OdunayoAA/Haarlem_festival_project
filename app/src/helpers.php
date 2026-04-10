<?php
$authUser = $_SESSION['user'] ?? null;
$authRole = $authUser['role'] ?? null;

function isRole(?string $r, string $need): bool
{
  return $r !== null && $r === $need;
}

function currentPath(): string
{
  $uri = $_SERVER['REQUEST_URI'] ?? '/';
  return strtok($uri, '?') ?: '/';
}

function navActive(string $href): bool
{
  $p = currentPath();
  if ($href === '/' && $p === '/') return true;
  if ($href !== '/' && str_starts_with($p, $href)) return true;
  return false;
}

function initials(?string $nameOrEmail): string
{
  $s = trim((string)$nameOrEmail);
  if ($s === '') return 'U';
  $parts = preg_split('/\s+/', $s);
  if (count($parts) >= 2) return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
  return strtoupper(substr($s, 0, 1));
}

function userLabel(array $u, ?string $role): string
{
  $email = (string)($u['email'] ?? '');
  $r = (string)($role ?? '');
  return $r !== '' ? ($email . ' (' . $r . ')') : $email;
}

$displayName = (string)($authUser['name'] ?? '') ?: (string)($authUser['email'] ?? '');
$avatarText = initials($displayName);
$roleText = strtoupper((string)$authRole);


// JAZZ HELPERS //

function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function redirect_with(string $path, array $data = []): void
{
    foreach ($data as $key => $value) {
        $_SESSION[$key] = $value;
    }

    redirect_to($path);
}
?>
