<?php
declare(strict_types=1);

function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function iniciarSesion(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function hayUsuarioAutenticado(): bool
{
    iniciarSesion();
    return isset($_SESSION['usuario']);
}

function exigirSesion(): void
{
    if (!hayUsuarioAutenticado()) {
        header('Location: index.php?estado=requerido');
        exit;
    }
}

function tokenCsrf(): string
{
    iniciarSesion();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function tokenCsrfValido(?string $tokenRecibido): bool
{
    iniciarSesion();
    if (empty($_SESSION['csrf_token']) || $tokenRecibido === null || $tokenRecibido === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $tokenRecibido);
}