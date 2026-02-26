<?php
$url = "https://open.er-api.com/v6/latest/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$valor = $data['rates']['MXN'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Divisa</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <h1>Divisa</h1>

    <h2>tipo de cambio de USD a otras monedas:</h2>
    <form method="post" action="">
        <label> cantidad:</label>
        <input type="number" name="cantidad" required>
        <button type="submit">Convertir</button>
        <br>
        
    </form>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cantidad = floatval($_POST['cantidad']);
    $convertido = $cantidad * $valor;
    echo "<h2>Resultado de la conversión:</h2>";
    echo "<p>$" . number_format($cantidad, 2) . " USD son $" . number_format($convertido, 2) . " MXN</p>";
}
?>

</body>
</html>