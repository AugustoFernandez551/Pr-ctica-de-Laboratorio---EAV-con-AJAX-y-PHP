<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/Productos/listar.css">
</head>
<body data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, "UTF-8") ?>">
    <main class="contenedor">
        <h1>Productos</h1>

        <section class="controles">
            <label>Categoría
                <select id="categoria">
                    <option value="">Todas</option>
                    <?php foreach ($data["categorias"] as $categoria): ?>
                        <option value="<?= (int) $categoria["id"] ?>">
                            <?= htmlspecialchars($categoria["nombre"], ENT_QUOTES, "UTF-8") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div id="filtros"></div>

            <label>Buscar
                <input id="buscador" type="search">
            </label>
        </section>

        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr><th>Producto</th><th>Categoría</th><th>Atributos</th></tr>
                </thead>
                <tbody id="resultados"></tbody>
            </table>
        </div>
    </main>

    <script src="<?= BASE_URL ?>/Assets/js/Productos/listar.js"></script>
</body>
</html>
