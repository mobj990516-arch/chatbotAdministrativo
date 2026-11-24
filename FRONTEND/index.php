<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistente Escolar - TecNM Tláhuac</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">
        <div class="chatbot">

            <!-- Encabezado -->
            <div class="encabezado">
                <div class="info-encabezado">
                    <div class="avatar">
                        <img src="img/logo.png" alt="Logo Asistente Escolar">
                    </div>
                    <div>
                        <h1>Asistente Escolar</h1>
                        <p>Información sobre trámites escolares</p>
                    </div>
                </div>
                <div class="estado-linea">
                    <span class="punto-verde"></span> En línea
                </div>
            </div>

            <!-- Área del chat -->
            <div id="chat" class="chat">
                <div class="divisor-fecha">Hoy</div>

                <!-- Tarjeta de Bienvenida -->
                <div class="tarjeta-bienvenida">
                    <h2>Hola, ¿en qué puedo ayudarte?</h2>
                    <p>Soy el asistente de trámites escolares.<br>
                    Puedes consultar información sobre cualquiera de los siguientes trámites:</p>
                </div>

                <!-- Menú de Tarjetas de Trámites -->
                <div class="seccion-opciones">
                    <span class="etiqueta-seccion">ELIGE UN TRÁMITE PARA COMENZAR</span>
                    
                    <div class="grid-opciones">
                        <button type="button" class="tarjeta-opcion" onclick="seleccionarTramite('Constancia de estudios')">
                            <div class="opcion-izquierda">
                                <span class="opcion-numero">01</span>
                                <div class="opcion-texto">
                                    <strong>Constancia de estudios</strong>
                                    <span>Consulta cómo solicitarla</span>
                                </div>
                            </div>
                            <span class="opcion-flecha">&#8250;</span>
                        </button>

                        <button type="button" class="tarjeta-opcion" onclick="seleccionarTramite('Inscripción')">
                            <div class="opcion-izquierda">
                                <span class="opcion-numero">02</span>
                                <div class="opcion-texto">
                                    <strong>Inscripción</strong>
                                    <span>Conoce el proceso de inscripción</span>
                                </div>
                            </div>
                            <span class="opcion-flecha">&#8250;</span>
                        </button>

                        <button type="button" class="tarjeta-opcion" onclick="seleccionarTramite('Historial académico')">
                            <div class="opcion-izquierda">
                                <span class="opcion-numero">03</span>
                                <div class="opcion-texto">
                                    <strong>Historial académico</strong>
                                    <span>Consulta tu trayectoria escolar</span>
                                </div>
                            </div>
                            <span class="opcion-flecha">&#8250;</span>
                        </button>

                        <button type="button" class="tarjeta-opcion" onclick="seleccionarTramite('Servicio social')">
                            <div class="opcion-izquierda">
                                <span class="opcion-numero">04</span>
                                <div class="opcion-texto">
                                    <strong>Servicio social</strong>
                                    <span>Información para realizarlo</span>
                                </div>
                            </div>
                            <span class="opcion-flecha">&#8250;</span>
                        </button>

                        <button type="button" class="tarjeta-opcion ancho-completo" onclick="seleccionarTramite('Titulación')">
                            <div class="opcion-izquierda">
                                <span class="opcion-numero">05</span>
                                <div class="opcion-texto">
                                    <strong>Titulación</strong>
                                    <span>Conoce los pasos para titularte</span>
                                </div>
                            </div>
                            <span class="opcion-flecha">&#8250;</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Entrada del mensaje -->
            <div class="zona-pie">
                <div class="zona-entrada">
                    <input
                        type="text"
                        id="mensaje"
                        placeholder="Escribe tu consulta aquí..."
                        autocomplete="off"
                    >
                    <button id="btnEnviar" onclick="enviarMensaje()">
                        Enviar <span>&#8593;</span>
                    </button>
                </div>
                <p class="nota-pie">Tu guía para resolver dudas sobre trámites escolares.</p>
            </div>

        </div>
    </div>

    <script src="chatbot.js"></script>

</body>
</html>