<?php
if (!isset($_POST['x1'])) {
    echo "Accede desde el formulario principal.";
    exit;
}

$x1 = $_POST['x1'];
$y1 = $_POST['y1'];
$x2 = $_POST['x2'];
$y2 = $_POST['y2'];

$distancia = sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h2>Resultado</h2>

<p>
d = √((<?php echo $x2 ?> − <?php echo $x1 ?>)² +
(<?php echo $y2 ?> − <?php echo $y1 ?>)²)
</p>

<p><strong>Distancia = <?php echo $distancia ?></strong></p>

<a href="index.html">Regresar</a>

</body>
</html>
