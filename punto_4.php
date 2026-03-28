<?php
/**
 * 1. LÓGICA DE NEGOCIO (MODELO / CONTROLADOR)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$resultados = [
    'union' => [],
    'interseccion' => [],
    'diffAB' => [],
    'diffBA' => []
];
$mostrar_resultados = false;
$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["A"], $_POST["B"])) {
    
    // CORRECCIÓN/MEJORA: Limpieza y normalización (opcionalmente pasar a minúsculas para comparar)
    $A = array_filter(array_map('trim', explode(",", $_POST["A"])), 'strlen');
    $B = array_filter(array_map('trim', explode(",", $_POST["B"])), 'strlen');

    if (!empty($A) || !empty($B)) {
        $mostrar_resultados = true;

        // Operaciones nativas
        $resultados['union'] = array_unique(array_merge($A, $B));
        
        // CORRECCIÓN: Usar array_values para reindexar y evitar huecos en los índices
        $resultados['interseccion'] = array_values(array_intersect($A, $B));
        $resultados['diffAB'] = array_values(array_diff($A, $B));
        $resultados['diffBA'] = array_values(array_diff($B, $A));
        
        // Ordenamos alfabética o numéricamente para estética
        foreach ($resultados as &$conjunto) {
            sort($conjunto);
        }
    } else {
        $mensaje_error = "Error: Ambos conjuntos están vacíos. Por favor, ingrese valores.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 4 - Operaciones con Conjuntos</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Análisis de Teoría de Conjuntos</h1>
        <p>Herramienta lógica - Punto 4</p>
    </header>

    <main>
        <section class="contenedor-formulario">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="campo">
                    <label for="A">Conjunto A (separado por comas):</label>
                    <input type="text" id="A" name="A" placeholder="Ej: 1, 2, 3, 4" 
                           value="<?php echo isset($_POST['A']) ? htmlspecialchars($_POST['A']) : ''; ?>" required>
                </div>

                <div class="campo">
                    <label for="B">Conjunto B (separado por comas):</label>
                    <input type="text" id="B" name="B" placeholder="Ej: 3, 4, 5, 6" 
                           value="<?php echo isset($_POST['B']) ? htmlspecialchars($_POST['B']) : ''; ?>" required>
                </div>

                <button type="submit" class="btn-primario">Calcular Operaciones</button>
            </form>
        </section>

        <?php if ($mensaje_error): ?>
            <div class="alerta-error" style="color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px auto; width: 80%; text-align: center;">
                <p><?php echo htmlspecialchars($mensaje_error); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mostrar_resultados): ?>
            <article class="resultado-display">
                <div class="historial-box" style="color: black; text-align: left; padding: 20px;">
                    <h3>Resultados del Análisis Lógico:</h3>
                    
                    <ul class="lista-resultados" style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 12px;">
                            <strong>Unión (A ∪ B):</strong> 
                            <span class="dato-conjunto">{ <?php echo htmlspecialchars(implode(", ", $resultados['union'])); ?> }</span>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <strong>Intersección (A ∩ B):</strong> 
                            <span class="dato-conjunto">{ <?php echo !empty($resultados['interseccion']) ? htmlspecialchars(implode(", ", $resultados['interseccion'])) : 'Ø (Vacío)'; ?> }</span>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <strong>Diferencia (A - B):</strong> 
                            <span class="dato-conjunto">{ <?php echo !empty($resultados['diffAB']) ? htmlspecialchars(implode(", ", $resultados['diffAB'])) : 'Ø'; ?> }</span>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <strong>Diferencia (B - A):</strong> 
                            <span class="dato-conjunto">{ <?php echo !empty($resultados['diffBA']) ? htmlspecialchars(implode(", ", $resultados['diffBA'])) : 'Ø'; ?> }</span>
                        </li>
                    </ul>

                    <nav style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                        <a href="punto_4.php" class="btn-link" style="text-decoration: none; font-weight: bold; color: #e74c3c;">Limpiar y reintentar</a>
                    </nav>
                </div>
            </article>
        <?php endif; ?>
    </main>

</body>
</html>