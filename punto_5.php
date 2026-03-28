<?php
/**
 * 1. LÓGICA DE NEGOCIO (MODELO / CONTROLADOR)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$numero_decimal = "";
$resultado_binario = "";
$mostrar_resultados = false;
$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero"])) {
    
    $num = $_POST["numero"];
    
    // Validamos que la entrada sea numérica
    if (is_numeric($num)) {
        $num = intval($num);
        $numero_decimal = $num;
        $mostrar_resultados = true;

        // Lógica de conversión: decbin() es la función nativa de PHP
        if ($num >= 0) {
            $resultado_binario = decbin($num);
        } else {
            // Manejo de números negativos (opcional)
            $resultado_binario = "Use números positivos";
        }
    } else {
        $mensaje_error = "Error: Por favor, ingrese un número entero válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 10 - Conversor Binario</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Conversor de Sistemas Numéricos</h1>
        <p>Taller PHP - Transformación Decimal a Binario</p>
    </header>

    <main>
        <section class="contenedor-formulario">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="campo">
                    <label for="numero">Ingrese el número decimal (Base 10):</label>
                    <input type="number" id="numero" name="numero" 
                           placeholder="Ej: 15" 
                           value="<?php echo htmlspecialchars((string)$numero_decimal); ?>" 
                           required>
                </div>
                <button type="submit" class="btn-primario">Convertir a Binario</button>
            </form>
        </section>

        <?php if ($mensaje_error): ?>
            <div class="alerta-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin: 10px auto; width: 80%; text-align: center;">
                <p><?php echo htmlspecialchars($mensaje_error); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mostrar_resultados): ?>
            <article class="resultado-display">
                <div class="historial-box" style="color: black; text-align: left; padding: 20px;">
                    <h3>Resultado del Procesamiento:</h3>
                    
                    <div style="background: #1e1e1e; color: #4af626; padding: 20px; border-radius: 5px; font-family: 'Courier New', monospace; font-size: 2rem; text-align: center; border: 2px solid #333; margin: 15px 0; letter-spacing: 2px;">
                        <strong><?php echo $resultado_binario; ?></strong>
                    </div>

                    <p><strong>Decimal ingresado:</strong> <?php echo htmlspecialchars($numero_decimal); ?></p>
                    <p><strong>Representación:</strong> Base 2</p>
                    
                    <nav style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                        <a href="punto_10.php" class="btn-link" style="text-decoration: none; font-weight: bold; color: #e74c3c;">Limpiar y nueva conversión</a>
                    </nav>
                </div>
            </article>
        <?php endif; ?>
    </main>

</body>
</html>