<?php

class ProductosModel extends Model
{
    public function categorias(): array
    {
        return $this->connect()
            ->query("SELECT id, nombre FROM categorias ORDER BY nombre")
            ->fetchAll();
    }

    public function filtrosPorCategoria(int $categoriaId): array
    {
        $statement = $this->connect()->prepare(
            "SELECT a.id, a.nombre, vp.valor
             FROM productos p
             INNER JOIN valores_productos vp ON vp.id_producto = p.id
             INNER JOIN atributos a ON a.id = vp.id_atributo
             WHERE p.id_categoria = :categoria_id
             GROUP BY a.id, a.nombre, vp.valor
             ORDER BY a.nombre, vp.valor"
        );
        $statement->execute([":categoria_id" => $categoriaId]);

        $atributos = [];
        foreach ($statement->fetchAll() as $fila) {
            $id = (int) $fila["id"];
            if (!isset($atributos[$id])) {
                $atributos[$id] = [
                    "id" => $id,
                    "nombre" => $fila["nombre"],
                    "valores" => [],
                ];
            }
            $atributos[$id]["valores"][] = $fila["valor"];
        }

        return array_values($atributos);
    }

    public function listar(?int $categoriaId, string $busqueda, array $filtros): array
    {
        $where = [];
        $params = [];

        if ($categoriaId !== null) {
            $where[] = "p.id_categoria = :categoria_id";
            $params[":categoria_id"] = $categoriaId;
        }
        if ($busqueda !== "") {
            $where[] = "p.nombre LIKE :busqueda";
            $params[":busqueda"] = "%{$busqueda}%";
        }
        $n = 0;
        foreach ($filtros as $atributoId => $valor) {
            $where[] = "EXISTS (
                SELECT 1 FROM valores_productos v{$n}
                WHERE v{$n}.id_producto = p.id
                  AND v{$n}.id_atributo = :atributo{$n}
                  AND v{$n}.valor = :valor{$n}
            )";
            $params[":atributo{$n}"] = $atributoId;
            $params[":valor{$n}"] = $valor;
            $n++;
        }

        $sql = "SELECT p.id, p.nombre, p.id_categoria, c.nombre AS categoria
                FROM productos p
                INNER JOIN categorias c ON c.id = p.id_categoria";
        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY p.id";

        $statement = $this->connect()->prepare($sql);
        $statement->execute($params);
        $productos = $statement->fetchAll();

        foreach ($productos as &$producto) {
            $producto["id"] = (int) $producto["id"];
            $producto["id_categoria"] = (int) $producto["id_categoria"];
            $producto["atributos"] = $this->valoresDelProducto($producto["id"]);
        }
        unset($producto);

        return $productos;
    }

    private function valoresDelProducto(int $productoId): array
    {
        $statement = $this->connect()->prepare(
            "SELECT a.nombre, vp.valor
             FROM valores_productos vp
             INNER JOIN atributos a ON a.id = vp.id_atributo
             WHERE vp.id_producto = :producto_id
             ORDER BY a.nombre"
        );
        $statement->execute([":producto_id" => $productoId]);

        return $statement->fetchAll();
    }
}
