// 1. Declaración de variables y tipos de datos Primitivos / Compuestos
const TITULO_APP = "Módulo JS"; // const
let totalUsuarios = 0;           // let y tipo Number

// Objeto nativo Date
const fechaActual = new Date(); 

// Arreglo (Vector) para almacenar la lista
const usuarios = []; 

// 2. Selección de elementos del DOM
const titulo = document.querySelector("#titulo");
const formulario = document.querySelector("#formulario");
const listaUsuarios = document.querySelector("#listaUsuarios");
const btnCargar = document.querySelector("#btnCargar");

// Modificación del DOM
titulo.textContent = `${TITULO_APP} - ${fechaActual.getFullYear()}`;

// 3. Función Arrow para procesar e insertar un usuario en el DOM
const agregarUsuario = (nombreInput) => {
    // Tipo de dato Objeto creado
    const nuevoUsuario = {
        id: usuarios.length + 1,
        nombre: nombreInput,
        activo: true
    };

    // Uso de método de Array: push()
    usuarios.push(nuevoUsuario);

    // Verificación de tipo de dato con typeof
    console.log(`Tipo de dato de nombre: ${typeof nuevoUsuario.nombre}`);

    // Modificación dinámica del DOM (createElement y appendChild)
    const li = document.createElement("li");
    
    // Template string
    li.textContent = `ID: ${nuevoUsuario.id} | Usuario: ${nuevoUsuario.nombre}`; 
    li.classList.add("usuario-item");
    
    listaUsuarios.appendChild(li);
};

// 4. Manejo de Eventos y prevención del comportamiento por defecto
formulario.addEventListener("submit", (e) => {
    e.preventDefault(); // Evita recargar la página

    const campoNombre = document.querySelector("#nombre");
    const valor = campoNombre.value.trim();

    // Estructura condicional
    if (valor !== "") {
        agregarUsuario(valor);
        campoNombre.value = ""; // Limpiar el input
    } else {
        alert("Por favor, ingrese un nombre válido."); // Función nativa alert
    }
});

// 5. Asincronía con Fetch API y Promesas (.then / .catch)
btnCargar.addEventListener("click", () => {
    fetch("https://jsonplaceholder.typicode.com/users")
        .then((respuesta) => respuesta.json())
        .then((datos) => {
            // Recorrer la colección devuelta por la API con forEach
            datos.slice(0, 3).forEach((usuarioApi) => {
                agregarUsuario(usuarioApi.name);
            });
        })
        .catch((error) => {
            console.error("Error al consumir la API:", error);
        });
});