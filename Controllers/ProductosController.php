<?php

class ProductosController extends Controller
{
    public function index(): void
    {
        $this->views->render($this, "listar", [
            "categorias" => $this->model->categorias(),
        ]);
    }

    public function listar(): void
    {
        $categoriaId = $this->categoriaId();
        $busqueda = trim((string) ($_GET["busqueda"] ?? ""));
        $filtros = $this->filtros();

        $this->json($this->model->listar($categoriaId, $busqueda, $filtros));
    }

    public function apiGetFiltros(): void
    {
        $categoriaId = $this->categoriaId();
        if ($categoriaId === null) {
            http_response_code(400);
            $this->json(["atributos" => []]);
        }

        $this->json([
            "atributos" => $this->model->filtrosPorCategoria($categoriaId),
        ]);
    }

    private function categoriaId(): ?int
    {
        $id = $_GET["categoria_id"] ?? "";
        return is_string($id) && ctype_digit($id) && (int) $id > 0 ? (int) $id : null;
    }

    private function filtros(): array
    {
        $recibidos = $_GET["filtros"] ?? [];
        if (!is_array($recibidos)) {
            return [];
        }

        $filtros = [];
        foreach ($recibidos as $atributoId => $valor) {
            if (ctype_digit((string) $atributoId) && is_string($valor) && $valor !== "") {
                $filtros[(int) $atributoId] = $valor;
            }
        }

        return $filtros;
    }

    private function json(array $data): never
    {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
