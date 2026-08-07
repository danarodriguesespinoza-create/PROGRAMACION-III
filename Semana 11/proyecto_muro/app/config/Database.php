<?php

class Database
{
    private string $host = '127.0.0.1';
    private string $puerto = '3307';
    private string $baseDatos = 'bd_muro';
    private string $usuario = 'root';
    private string $clave = ''; // Agrega tu clave si le asignaste una a root

    public function conectar(): PDO
    {
        $dsn = "mysql:host={$this->host};port={$this->puerto};dbname={$this->baseDatos};charset=utf8mb4";

        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        return new PDO($dsn, $this->usuario, $this->clave, $opciones);
    }
}