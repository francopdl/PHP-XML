<?php
$archivo_xml = "tareas.xml";


if (!file_exists($archivo_xml)) {
    $nuevo = new SimpleXMLElement("<tareas></tareas>");
    $nuevo->asXML($archivo_xml);
}

$xml = simplexml_load_file($archivo_xml);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
    $nuevaTarea = trim($_POST["nueva_tarea"]);

    if ($nuevaTarea !== "") {
        $xml->addChild("tarea", htmlspecialchars($nuevaTarea));
        $xml->asXML($archivo_xml);
    }

    header("Location: interfaz.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "eliminar") {
    $indice = (int) $_POST["indice"];

    unset($xml->tarea[$indice]);
    $xml->asXML($archivo_xml);

    header("Location: interfaz.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tareas</title>
</head>
<body>
    <h1>Lista de Tareas</h1>

    
    <ul>
        <?php foreach ($xml->tarea as $i => $t) : ?>
            <li>
                <?= htmlspecialchars($t) ?>
                <!-- Botón de eliminar -->
                <form method="POST" action="interfaz.php" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="indice" value="<?= $i ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

 
    <form method="POST" action="interfaz.php">
        <input type="hidden" name="accion" value="agregar">
        <input type="text" name="nueva_tarea" placeholder="Escribe una nueva tarea" required>
        <button type="submit">Agregar</button>
    </form>
</body>
</html>
