const baseUrl = document.body.dataset.baseUrl;
const categoria = document.getElementById("categoria");
const filtros = document.getElementById("filtros");
const buscador = document.getElementById("buscador");
const resultados = document.getElementById("resultados");
let temporizador;

async function cargarFiltros() {
    filtros.replaceChildren();

    if (!categoria.value) {
        await listarProductos();
        return;
    }

    try {
        const respuesta = await fetch(
            `${baseUrl}/productos/apiGetFiltros?categoria_id=${encodeURIComponent(categoria.value)}`
        );
        const datos = await respuesta.json();

        datos.atributos.forEach((atributo) => {
            const etiqueta = document.createElement("label");
            etiqueta.textContent = `${atributo.nombre}: `;

            const selector = document.createElement("select");
            selector.name = `filtros[${atributo.id}]`;
            selector.dataset.atributoId = atributo.id;

            const todos = document.createElement("option");
            todos.value = "";
            todos.textContent = "Todos";
            selector.append(todos);

            atributo.valores.forEach((valor) => {
                const opcion = document.createElement("option");
                opcion.value = valor;
                opcion.textContent = valor;
                selector.append(opcion);
            });

            selector.addEventListener("change", listarProductos);
            etiqueta.append(selector);
            filtros.append(etiqueta);
        });
    } catch (error) {
        console.error(error);
    }

    await listarProductos();
}

async function listarProductos() {
    const parametros = new URLSearchParams();
    if (categoria.value) {
        parametros.set("categoria_id", categoria.value);
    }
    if (buscador.value.trim()) {
        parametros.set("busqueda", buscador.value.trim());
    }

    filtros.querySelectorAll("select").forEach((selector) => {
        if (selector.value) {
            parametros.set(`filtros[${selector.dataset.atributoId}]`, selector.value);
        }
    });

    try {
        const respuesta = await fetch(`${baseUrl}/productos/listar?${parametros.toString()}`);
        const productos = await respuesta.json();
        renderizarProductos(productos);
    } catch (error) {
        console.error(error);
        resultados.replaceChildren();
    }
}

function renderizarProductos(productos) {
    resultados.replaceChildren();

    productos.forEach((producto) => {
        const fila = document.createElement("tr");
        const productoCelda = document.createElement("td");
        const categoriaCelda = document.createElement("td");
        const atributosCelda = document.createElement("td");

        productoCelda.textContent = producto.nombre;
        categoriaCelda.textContent = producto.categoria;
        atributosCelda.textContent = producto.atributos
            .map((atributo) => `${atributo.nombre}: ${atributo.valor}`)
            .join(", ");

        fila.append(productoCelda, categoriaCelda, atributosCelda);
        resultados.append(fila);
    });
}

categoria.addEventListener("change", cargarFiltros);
buscador.addEventListener("input", () => {
    clearTimeout(temporizador);
    temporizador = setTimeout(listarProductos, 400);
});

listarProductos();
