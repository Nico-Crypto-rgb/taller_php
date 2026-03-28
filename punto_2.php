<?php 
// 1. CONFIGURACIÓN DE ERRORES (Solo para desarrollo)
error_reporting(E_ALL); 
ini_set('display_errors', 1); 

// 2. LÓGICA DE PROCESAMIENTO (Controlador)
$resultado_html = ""; // Variable para almacenar el bloque de respuesta

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero"])) {
    $num = intval($_POST["numero"]); 
    $op = $_POST["operacion"];

    // Abrimos el contenedor del resultado
    $resultado_html = "<div class='resultado-box' style='background: white; padding: 20px; border-radius: 8px; margin-top: 20px; color: black; width: 350px; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); text-align: center;'>";

    if ($op == "fibonacci") {
        $a = 0; $b = 1;
        $serie_array = [];
        for ($i = 0; $i < $num; $i++) {
            $serie_array[] = $a;
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }
        $resultado_html .= "<h3>Serie Fibonacci ($num términos):</h3>";
        $resultado_html .= "<p style='word-wrap: break-word;'>" . implode(", ", $serie_array) . "</p>";

    } elseif ($op == "factorial") {
        $factorial = 1;
        for ($i = 1; $i <= $num; $i++) {
            $factorial *= $i;
        }
        $resultado_html .= "<h3>Factorial de $num:</h3>";
        $resultado_html .= "<p style='font-size: 24px; font-weight: bold;'>$factorial</p>";
    }

    $resultado_html .= "</div>"; // Cerramos el contenedor
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 2 - Calculadora Matemática</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Calculadora Matemática</h1>
    </header>

    <main>
        <form method="POST" action="punto_2.php">
            <div class="campo">
                <label for="numero">Ingrese un número:</label>
                <input type="number" id="numero" name="numero" placeholder="Ej: 5" required min="0">
            </div>

            <div class="campo">
                <label for="operacion">Seleccione operación:</label>
                <select id="operacion" name="operacion" style="width: 100%; padding: 10px; margin: 10px 0;">
                    <option value="fibonacci">Serie Fibonacci</option>
                    <option value="factorial">Factorial</option>
                </select>
            </div>

            <button type="submit">Calcular</button>
        </form>

        <?php echo $resultado_html; ?>
    </main>

</body>
</html>