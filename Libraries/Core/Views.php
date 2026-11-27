<?php

class Views
{
    public function render(Controller $controller, string $view, array $data = []): void
    {
        $folder = str_replace("Controller", "", get_class($controller));
        $file = "Views/{$folder}/{$view}.php";

        if (!file_exists($file)) {
            http_response_code(404);
            exit("Vista no encontrada.");
        }

        require $file;
    }
}
