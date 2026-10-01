<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chatbot de Trámites Escolares</title>

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">

        <div class="chatbot">

            <!-- Encabezado -->
            <div class="encabezado">
                <div class="avatar">🤖</div>

                <div>
                    <h1>Asistente Escolar</h1>
                    <p>Información sobre trámites escolares</p>
                </div>
            </div>

            <!-- Área del chat -->
            <div id="chat" class="chat">

                <div class="mensaje bot">
                    <div class="icono">🤖</div>

                    <div class="burbuja">
                        Hola 👋<br><br>
                        Soy el asistente de trámites escolares.
                        Puedo ayudarte a consultar información sobre
                        constancias, inscripciones, historial académico,
                        servicio social y otros trámites.
                        <br><br>
                        ¿Qué trámite necesitas consultar?
                    </div>
                </div>

            </div>

            <!-- Entrada del mensaje -->
            <div class="zona-entrada">

                <input
                    type="text"
                    id="mensaje"
                    placeholder="Escribe tu pregunta..."
                    autocomplete="off"
                >

                <button onclick="enviarMensaje()">
                    Enviar
                </button>

            </div>

        </div>

    </div>

    <script src="chatbot.js"></script>

</body>

</html>