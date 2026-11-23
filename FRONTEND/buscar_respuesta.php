<?php
header('Content-Type: application/json; charset=utf-8');

// Configuración de base de datos
$host     = "localhost";
$user     = "root";
$password = "";
$database = "chatbot_escolar";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(["respuesta" => "Error de conexión con la base de datos."]);
    exit;
}

$conn->set_charset("utf8mb4");

// Leer el mensaje recibido por POST
$input   = json_decode(file_get_contents("php://input"), true);
$mensajeOriginal = trim($input['mensaje'] ?? '');

if (empty($mensajeOriginal)) {
    echo json_encode(["respuesta" => "Por favor escribe una pregunta válida."]);
    exit;
}

// Normalizar texto (quitar acentos)
function normalizarTexto($texto) {
    $texto = strtolower($texto);
    $buscar  = array('á', 'é', 'í', 'ó', 'ú', 'à', 'è', 'ì', 'ò', 'ù', 'ä', 'ë', 'ï', 'ö', 'ü');
    $reemplaz = array('a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u');
    return str_replace($buscar, $reemplaz, $texto);
}

$mensajeNormalizado = normalizarTexto($mensajeOriginal);

// 1. Manejo del Saludo (Genera la lista dinámicamente desde la BD)
if (strpos($mensajeNormalizado, 'hola') !== false) {
    
    // Obtener todos los nombres de trámites disponibles
    $resTramites = $conn->query("SELECT nombre FROM tramites ORDER BY nombre ASC");
    $listaTramites = "";

    if ($resTramites && $resTramites->num_rows > 0) {
        while ($row = $resTramites->fetch_assoc()) {
            $listaTramites .= "• " . htmlspecialchars($row['nombre']) . "<br>";
        }
    } else {
        $listaTramites = "• No hay trámites registrados por el momento.";
    }

    $respuestaHola = "¡Hola! 👋<br><br>Soy el asistente de trámites escolares. Actualmente puedo darte información sobre los siguientes trámites:<br><br>" . $listaTramites . "<br>¿De cuál de ellos necesitas información?";

    // Registrar saludo en historial
    $stmtHist = $conn->prepare("INSERT INTO historial_consultas (pregunta, respuesta_encontrada) VALUES (?, 1)");
    if ($stmtHist) {
        $stmtHist->bind_param("s", $mensajeOriginal);
        $stmtHist->execute();
        $stmtHist->close();
    }

    echo json_encode(["respuesta" => $respuestaHola]);
    $conn->close();
    exit;
}

// 2. Tokenizar y buscar coincidencias en la BD
$palabras = explode(" ", $mensajeNormalizado);
$condiciones = [];
$params = [];
$tipos = "";

foreach ($palabras as $palabra) {
    $palabra = trim($palabra);
    if (strlen($palabra) > 3) {
        $condiciones[] = "(LOWER(nombre) LIKE ? OR LOWER(keywords) LIKE ?)";
        $params[] = '%' . $palabra . '%';
        $params[] = '%' . $palabra . '%';
        $tipos .= "ss";
    }
}

$respuestaFinal = null;
$encontrado = 0;

if (!empty($condiciones)) {
    $sql = "SELECT nombre, descripcion, requisitos, procedimiento, horario, departamento, costo 
            FROM tramites 
            WHERE " . implode(" OR ", $condiciones) . " LIMIT 1";
            
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($fila = $resultado->fetch_assoc()) {
            $encontrado = 1;
            $costoTexto = ($fila['costo'] > 0) ? "$" . number_format($fila['costo'], 2) : "Gratuito";

            $respuestaFinal = "<strong>" . htmlspecialchars($fila['nombre']) . "</strong><br><br>";
            
            if (!empty($fila['descripcion'])) {
                $respuestaFinal .= htmlspecialchars($fila['descripcion']) . "<br><br>";
            }
            if (!empty($fila['requisitos'])) {
                $respuestaFinal .= "<strong>📋 Requisitos:</strong><br>" . htmlspecialchars($fila['requisitos']) . "<br><br>";
            }
            if (!empty($fila['procedimiento'])) {
                $respuestaFinal .= "<strong>📝 Procedimiento:</strong><br>" . htmlspecialchars($fila['procedimiento']) . "<br><br>";
            }
            if (!empty($fila['horario'])) {
                $respuestaFinal .= "<strong>⏰ Horario de atención:</strong> " . htmlspecialchars($fila['horario']) . "<br>";
            }
            if (!empty($fila['departamento'])) {
                $respuestaFinal .= "<strong>📍 Departamento:</strong> " . htmlspecialchars($fila['departamento']) . "<br>";
            }
            
            $respuestaFinal .= "<strong>💰 Costo:</strong> " . $costoTexto;
        }
        $stmt->close();
    }
}

// 3. Fallback en caso de no encontrar coincidencia
if (!$respuestaFinal) {
    // Reutilizar la lista de trámites
    $resTramites = $conn->query("SELECT nombre FROM tramites ORDER BY nombre ASC");
    $listaTramites = "";
    if ($resTramites && $resTramites->num_rows > 0) {
        while ($row = $resTramites->fetch_assoc()) {
            $listaTramites .= "• " . htmlspecialchars($row['nombre']) . "<br>";
        }
    }

    $respuestaFinal = "No encontré información para esa consulta. 🤔<br><br>Por favor intenta preguntar sobre alguno de estos trámites disponibles:<br><br>" . $listaTramites;
}

// 4. Registrar la consulta en la BD
$stmtHist = $conn->prepare("INSERT INTO historial_consultas (pregunta, respuesta_encontrada) VALUES (?, ?)");
if ($stmtHist) {
    $stmtHist->bind_param("si", $mensajeOriginal, $encontrado);
    $stmtHist->execute();
    $stmtHist->close();
}

echo json_encode(["respuesta" => $respuestaFinal]);
$conn->close();
?>