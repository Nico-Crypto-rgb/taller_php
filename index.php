<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller de PHP</title>
    <link rel="stylesheet" href="estilos.css?v=1.0">
</head>
<body>

    <h1>Taller de PHP</h1>

    <form method="post">
        <label>Ingrese la frase:</label>
        <input type="text" name="frase" required>
        <button type="submit">Convertir</button>
    </form>

    <?php
    if ($_POST) { // Verificar si se ha enviado el formulario
        $entrada = $_POST['frase']; // Obtener la frase ingresada
        $fraseLimpia = str_replace('-', ' ', $entrada); // Reemplazar guiones por espacios
        $palabras = explode(' ', $fraseLimpia);  // Dividir la frase en palabras
        $acronimo = ""; // Inicializar variable para el acrónimo

        foreach ($palabras as $palabra) { // Iterar sobre cada palabra
            $palabra = trim($palabra); // Eliminar espacios en blanco al inicio y al final
            if (!empty($palabra)) { // Verificar que la palabra no esté vacía
                $palabraLimpia = preg_replace('/[^a-zA-Z0-9]/', '', $palabra); // Eliminar caracteres no alfanuméricos
                if (!empty($palabraLimpia)) { // Verificar que la palabra limpia no esté vacía
                    $acronimo .= strtoupper($palabraLimpia[0]); // Agregar la primera letra en mayúscula al acrónimo
                }
            }
        }

        echo "<div style='text-align:center; margin-top:20px;'>";
        echo "<h2>El acrónimo generado es: $acronimo</h2>"; 
        echo "</div>"; // fin del PHP
    }
    ?>
</body>
</html>