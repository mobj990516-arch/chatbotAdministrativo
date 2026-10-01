function enviarMensaje() {

    const entrada = document.getElementById("mensaje");
    const chat = document.getElementById("chat");

    const texto = entrada.value.trim();

    if (texto === "") {
        return;
    }

    // Mostrar mensaje del usuario
    chat.innerHTML += `
        <div class="mensaje usuario">

            <div class="burbuja">
                ${texto}
            </div>

        </div>
    `;

    // Obtener respuesta
    const respuesta = generarRespuesta(texto);

    // Mostrar respuesta del chatbot
    chat.innerHTML += `
        <div class="mensaje bot">

            <div class="icono">
                🤖
            </div>

            <div class="burbuja">
                ${respuesta}
            </div>

        </div>
    `;

    // Limpiar input
    entrada.value = "";

    // Mantener el chat abajo
    chat.scrollTop = chat.scrollHeight;
}


function generarRespuesta(texto) {

    texto = texto.toLowerCase();

    if (texto.includes("hola")) {

        return `
            ¡Hola! 👋<br><br>
            ¿En qué trámite escolar necesitas información?
        `;

    }

    if (texto.includes("constancia")) {

        return `
            <strong>Constancia de estudios</strong><br><br>

            Es un documento que acredita que eres estudiante
            de la institución.<br><br>

            <strong>Requisitos:</strong><br>
            • Matrícula<br>
            • Credencial escolar
        `;

    }

    if (texto.includes("inscripcion") || texto.includes("inscripción")) {

        return `
            <strong>Inscripción</strong><br><br>

            Para realizar tu inscripción debes presentar
            la documentación solicitada por Servicios Escolares.
        `;

    }

    if (texto.includes("historial")) {

        return `
            <strong>Historial académico</strong><br><br>

            El historial académico contiene las materias y
            calificaciones obtenidas durante tus estudios.
        `;

    }

    if (texto.includes("servicio social")) {

        return `
            <strong>Servicio social</strong><br><br>

            Aquí podrás consultar los requisitos, documentos
            y procedimiento para iniciar tu servicio social.
        `;

    }

    return `
        No encontré información para esa consulta. 🤔<br><br>

        Puedes preguntar, por ejemplo:<br>

        • ¿Cómo saco una constancia?<br>
        • ¿Qué necesito para inscribirme?<br>
        • ¿Cómo obtengo mi historial?<br>
        • ¿Qué necesito para servicio social?
    `;
}


// Permitir enviar con la tecla Enter

document.getElementById("mensaje").addEventListener("keydown", function(event) {

    if (event.key === "Enter") {
        enviarMensaje();
    }

});