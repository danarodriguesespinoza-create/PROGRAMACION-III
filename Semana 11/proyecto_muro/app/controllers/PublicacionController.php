<?php

class PublicacionController
{
    public function __construct(private Publicacion $modelo)
    {
    }

    public function procesar(): void
    {
        $accion = $_GET['accion'] ?? 'listar';

        switch ($accion) {
            case 'crear':
                $this->crear();
                break;
            case 'eliminar':
                $this->eliminar();
                break;
            default:
                $this->listar();
        }
    }

    private function listar(array $errores = []): void
    {
        $publicaciones = $this->modelo->obtenerTodas();
        require __DIR__ . '/../views/muro/index.php';
    }

    private function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir();
        }

        $contenido = trim($_POST['contenido'] ?? '');
        $errores = [];

        if ($contenido === '') {
            $errores[] = 'La publicación no puede estar vacía.';
        } elseif (mb_strlen($contenido) > 500) {
            $errores[] = 'La publicación no puede superar 500 caracteres.';
        }

        if ($errores !== []) {
            $this->listar($errores);
            return;
        }

        $this->modelo->crear($contenido);
        $this->redirigir();
    }

    private function eliminar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir();
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->modelo->eliminar($id);
        }

        $this->redirigir();
    }

    private function redirigir(): never
    {
        header('Location: index.php');
        exit;
    }
}