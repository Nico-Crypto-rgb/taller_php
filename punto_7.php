<?php
// 1. LÓGICA DE NEGOCIO
session_start(); 

// Inicializar la sesión del historial si no existe para evitar errores de índice
if (!isset($_SESSION['historial'])) {
    $_SESSION['historial'] = [];
}

$resultado_msg = "";
$clase_alerta = "";

// Lógica para borrar el historial
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['limpiar'])) {
    $_SESSION['historial'] = [];
    // Opcional: Redirigir para evitar reenvío de formulario al refrescar
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Lógica de cálculo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['n1'], $_POST['n2'], $_POST['operacion'])) {
    $n1 = floatval($_POST['n1']); 
    $n2 = floatval($_POST['n2']);
    $op = $_POST['operacion'];
    $error = false;
    $simbolo = "";
    $res = 0;

    switch ($op) {
        case 'suma': $res = $n1 + $n2; $simbolo = "+"; break;
        case 'resta': $res = $n1 - $n2; $simbolo = "-"; break;
        case 'multi': $res = $n1 * $n2; $simbolo = "*"; break;
        case 'div': 
            if ($n2 != 0) {
                $res = $n1 / $n2; $simbolo = "/";
            } else {
                $res = "Error (Div/0)"; 
                $error = true;
                $simbolo = "/";
            }
            break;
        case 'porcentaje': 
            $res = ($n1 * $n2) / 100; 
            $simbolo = "% de"; 
            break;
    }

    $resultado_msg = "Resultado: " . $res;
    $clase_alerta = $error ? "alerta-error" : "alerta-exito";

    if (!$error) {
        $registro = "$n1 $simbolo $n2 = $res";
        array_unshift($_SESSION['historial'], $registro); 
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Pro - Punto 7</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Calculadora Matemática</h1>
    </header>

    <main>
        <section class="contenedor-calculadora">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="campo">
                    <label for="n1">Número 1:</label>
                    <input type="number" id="n1" name="n1" step="any" required>
                </div>

                <div class="campo">
                    <label for="operacion">Operación:</label>
                    <select id="operacion" name="operacion">
                        <option value="suma">Suma (+)</option>
                        <option value="resta">Resta (-)</option>
                        <option value="multi">Multiplicación (*)</option>
                        <option value="div">División (/)</option>
                        <option value="porcentaje">Porcentaje (%)</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="n2">Número 2:</label>
                    <input type="number" id="n2" name="n2" step="any" required>
                </div>

                <button type="submit" class="btn-primario">Calcular</button>
            </form>
        </section>

        <?php if ($resultado_msg !== ""): ?>
            <section class="resultado-display">
                <div class="<?php echo $clase_alerta; ?>" style="padding: 15px; border-radius: 8px; margin: 10px auto; width: fit-content; min-width: 200px; text-align: center;">
                    <h2><?php echo htmlspecialchars($resultado_msg); ?></h2>
                </div>
            </section>
        <?php endif; ?>

        <article class="historial-box">
            <h3>Historial de Operaciones</h3>
            <ul class="lista-historial">
                <?php 
                if (!empty($_SESSION['historial'])) {
                    foreach ($_SESSION['historial'] as $operacion) {
                        echo "<li>" . htmlspecialchars($operacion) . "</li>";
                    }
                } else {
                    echo "<li class='vacio'>No hay operaciones recientes.</li>";
                }
                ?>
            </ul>
            
            <?php if (!empty($_SESSION['historial'])): ?>
                <form method="POST" class="form-limpiar">
                    <button type="submit" name="limpiar" class="btn-peligro">Borrar Historial</button>
                </form>
            <?php endif; ?>
        </article>
    </main>

</body>
</html>