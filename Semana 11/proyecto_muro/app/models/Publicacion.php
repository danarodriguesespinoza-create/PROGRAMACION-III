<?php

class Publicacion
{
    public function __construct(private PDO $pdo)
    {
    }

    public function obtenerTodas(): array
    {
        $sql = 'SELECT id, contenido, publicado_en
                FROM publicaciones
                ORDER BY id DESC';

        return $this->pdo->query($sql)->fetchAll();
    }

    public function crear(string $contenido): bool
    {
        $sql = 'INSERT INTO publicaciones (contenido)
                VALUES (:contenido)';

        $sentencia = $this->pdo->prepare($sql);
        return $sentencia->execute(['contenido' => $contenido]);
    }

    public function eliminar(int $id): bool
    {
        $sql = 'DELETE FROM publicaciones WHERE id = :id';
        $sentencia = $this->pdo->prepare($sql);
        return $sentencia->execute(['id' => $id]);
    }
}