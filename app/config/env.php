<?php

trait EnvLoader {

    public function cargarEnv(string $archivo): void{

        if (!file_exists($archivo)) {
            throw new Exception("No se encontró el archivo .env");
        }

        $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lineas as $linea) {

            $linea = trim($linea);

            // Ignorar comentarios
            if (str_starts_with($linea, '#')) {
                continue;
            }

            // Ignorar líneas sin asignación
            if (!str_contains($linea, '=')) {
                continue;
            }

            [$clave, $valor] = explode('=', $linea, 2);

            $clave = trim($clave);
            $valor = trim($valor);

            if ($clave !== '') {
                $_ENV[$clave] = $valor;
            }
        }
    }
}