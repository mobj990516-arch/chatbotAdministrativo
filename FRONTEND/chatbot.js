// Función para enviar la consulta al hacer clic en una tarjeta
function seleccionarTramite(tramite) {
    const entrada = document.getElementById("mensaje");
    entrada.value = tramite;
    enviarMensaje();
}

async function enviarMensaje() {
    const entrada = document.getElementById("mensaje");
    const chat = document.getElementById("chat");
    const texto = entrada.value.trim();

    if (texto === "") return;

    // Mostrar mensaje del usuario
    chat.innerHTML += `
        <div class="mensaje usuario">
            <div class="burbuja">${texto}</div>
        </div>
    `;

    // Limpiar input
    entrada.value = "";
    chat.scrollTop = chat.scrollHeight;

    // Indicador temporal de "Escribiendo..."
    const idCargando = "cargando-" + Date.now();
    chat.innerHTML += `
        <div class="mensaje bot" id="${idCargando}">
            <img src="img/logo.png" class="icono-bot" alt="Bot">
            <div class="burbuja cargando"><i>Escribiendo...</i></div>
        </div>
    `;
    chat.scrollTop = chat.scrollHeight;

    try {
        const response = await fetch("buscar_respuesta.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ mensaje: texto })
        });

        const data = await response.json();

        // Quitar indicador
        const elementoCargando = document.getElementById(idCargando);
        if (elementoCargando) elementoCargando.remove();

        // Mostrar respuesta del servidor
        chat.innerHTML += `
            <div class="mensaje bot">
                <img src="img/logo.png" class="icono-bot" alt="Bot">
                <div class="burbuja">${data.respuesta}</div>
            </div>
        `;

    } catch (error) {
        const elementoCargando = document.getElementById(idCargando);
        if (elementoCargando) elementoCargando.remove();

        chat.innerHTML += `
            <div class="mensaje bot">
                <img src="img/logo.png" class="icono-bot" alt="Bot">
                <div class="burbuja">Ocurrió un error al procesar tu solicitud.</div>
            </div>
        `;
    }

    chat.scrollTop = chat.scrollHeight;
}

// Enviar con la tecla Enter
document.getElementById("mensaje").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        enviarMensaje();
    }
});