<?php
// 1. LÓGICA DE NEGOCIO (Controlador)
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Nodo {
    public $valor;
    public $izq;
    public $der;

    function __construct($valor) {
        $this->valor = $valor;
        $this->izq = null;
        $this->der = null;
    }
}

function construirArbol($preorden, $inorden) {
    if (empty($preorden) || empty($inorden)) return null;

    $raizValor = $preorden[0];
    $nodo = new Nodo($raizValor);

    $indice = array_search($raizValor, $inorden);

    // Dividir los arreglos para las subramas
    $inIzq = array_slice($inorden, 0, $indice);
    $inDer = array_slice($inorden, $indice + 1);

    $preIzq = array_slice($preorden, 1, count($inIzq));
    $preDer = array_slice($preorden, 1 + count($inIzq));

    $nodo->izq = construirArbol($preIzq, $inIzq);
    $nodo->der = construirArbol($preDer, $inDer);

    return $nodo;
}

// Función para visualizar el árbol de forma jerárquica
function mostrarArbol($nodo, $nivel = 0) {
    if ($nodo == null) return "";

    $espacios = str_repeat("&nbsp;&nbsp;&nbsp;&nbsp;", $nivel);
    $rama = ($nivel > 0) ? "└── " : "";
    
    $resultado = "<div style='font-family: monospace; font-size: 1.2rem; margin: 5px 0;'>";
    $resultado .= $espacios . $rama . "<strong style='color: #e74c3c;'>" . htmlspecialchars($nodo->valor) . "</strong>";
    $resultado .= "</div>";

    $resultado .= mostrarArbol($nodo->izq, $nivel + 1);
    $resultado .= mostrarArbol($nodo->der, $nivel + 1);

    return $resultado;
}

$resultado_html = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["preorden"])) {
    $pre = array_map('trim', explode(",", $_POST["preorden"]));
    $in = array_map('trim', explode(",", $_POST["inorden"]));

    if (count($pre) === count($in)) {
        $arbol = construirArbol($pre, $in);
        $resultado_html = mostrarArbol($arbol);
    } else {
        $resultado_html = "<p style='color: red;'>Error: Las secuencias deben tener el mismo número de elementos.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Punto 8 - Árbol Binario</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <h1>Construcción de Árbol Binario</h1>
    </header>

    <main>
        <section class="contenedor-formulario">
            <form method="POST">
                <div class="campo">
                    <label for="preorden">Recorrido Preorden (separado por comas):</label>
                    <input type="text" id="preorden" name="preorden" placeholder="A, B, D, E, C" required>
                </div>

                <div class="campo">
                    <label for="inorden">Recorrido Inorden (separado por comas):</label>
                    <input type="text" id="inorden" name="inorden" placeholder="D, B, E, A, C" required>
                </div>

                <button type="submit" class="btn-primario">Construir Árbol</button>
            </form>
        </section>

        <?php if ($resultado_html !== ""): ?>
            <article class="historial-box" style="width: 450px; text-align: left;">
                <h3>Estructura del Árbol Generado:</h3>
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 5px solid #e74c3c;">
                    <?php echo $resultado_html; ?>
                </div>
            </article>
        <?php endif; ?>
    </main>

</body>
</html>