<?php
/**
 * 1. LÓGICA DE NEGOCIO (MODELO / CONTROLADOR)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$promedio = 0;
$mediana = 0;
$modas = [];
$mostrar_resultados = false;
$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros"])) {
    
    $entradaRaw = $_POST["numeros"];
    // CORRECCIÓN: Usamos array_filter para eliminar entradas vacías si el usuario pone comas de más (ej: 1,2,,3)
    $entradaArray = array_filter(explode(",", $entradaRaw), 'strlen');
    
    $numeros = array_filter(array_map('trim', $entradaArray), 'is_numeric');
    $numeros = array_map('floatval', $numeros);
    $cantidad = count($numeros);

    if ($cantidad > 0) {
        $mostrar_resultados = true;

        // 1. Cálculo de Promedio
        $promedio = array_sum($numeros) / $cantidad;

        // 2. Cálculo de Mediana
        sort($numeros);
        if ($cantidad % 2 == 0) {
            $mediana = ($numeros[$cantidad / 2 - 1] + $numeros[$cantidad / 2]) / 2;
        } else {
            $mediana = $numeros[floor($cantidad / 2)];
        }

        // 3. Cálculo de Moda
        $frecuencia = array_count_values(array_map('strval', $numeros));
        $maxFrecuencia = max($frecuencia);
        
        // CORRECCIÓN LÓGICA: Si la frecuencia máxima es 1 y hay más de un número, no hay moda real.
        if ($maxFrecuencia > 1) {
            foreach ($frecuencia as $num => $freq) {
                if ($freq == $maxFrecuencia) {
                    $modas[] = $num;
                }
            }
        } else {
            $modas = ["No hay moda (Amodal)"];
        }
    } else {
        $mensaje_error = "Error: Por favor, ingrese al menos un número válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 3 - Análisis Estadístico</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Herramientas de Análisis Estadístico</h1>
        <p>Taller PHP - Punto 3</p>
    </header>

    <main>
        <section class="contenedor-formulario">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="campo">
                    <label for="numeros">Ingrese números (separados por coma):</label>
                    <input type="text" id="numeros" name="numeros" 
                           placeholder="Ej: 5, 8, 2, 5, 10" 
                           value="<?php echo isset($_POST['numeros']) ? htmlspecialchars($_POST['numeros']) : ''; ?>" 
                           required>
                </div>
                <button type="submit" class="btn-primario">Calcular Estadísticas</button>
            </form>
        </section>

        <?php if ($mensaje_error): ?>
            <div class="alerta-error" style="color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px auto; width: 80%; text-align: center;">
                <p><?php echo htmlspecialchars($mensaje_error); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mostrar_resultados): ?>
            <article class="resultado-display">
                <div class="historial-box" style="color: black; text-align: left; padding: 20px;">
                    <h3>Resultados del Análisis:</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><strong>Promedio:</strong> <?php echo number_format($promedio, 2); ?></li>
                        <li style="margin-bottom: 10px;"><strong>Mediana:</strong> <?php echo htmlspecialchars($mediana); ?></li>
                        <li style="margin-bottom: 10px;"><strong>Moda:</strong> <?php echo htmlspecialchars(implode(", ", $modas)); ?></li>
                    </ul>
                    <nav style="margin-top: 20px;">
                        <a href="punto_3.php" class="btn-link" style="text-decoration: none; font-weight: bold; color: #e74c3c;">Nueva consulta</a>
                    </nav>
                </div>
            </article>
        <?php endif; ?>
    </main>

</body>
</html>