<?php

$moneda_origen = "USD"; 
$cantidad_input = ""; 
$mensaje_resultado = "";

// 2. Procesar solo si el formulario fue enviado (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // CORRECCIÓN AQUÍ: Usamos '??' para evitar el error si el dato falta
    $moneda_origen = $_POST['moneda'] ?? 'USD';
    $cantidad_input = $_POST['cantidad'] ?? 0;
    
    $cantidad_float = floatval($cantidad_input);

    // Construir URL dinámica
    $url = "https://open.er-api.com/v6/latest/" . $moneda_origen;

    // Consumo de API (cURL)
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    
    // Verificar si hubo error en cURL
    if(curl_errno($ch)){
        $mensaje_resultado = "Error de conexión: " . curl_error($ch);
    } else {
        $data = json_decode($response, true);
        
        // Verificar si la moneda MXN existe en la respuesta
        if (isset($data['rates']['MXN'])) {
            $tasa_cambio = $data['rates']['MXN'];
            $conversion = $cantidad_float * $tasa_cambio;

            $mensaje_resultado = number_format($cantidad_float, 2) . " " . $moneda_origen . " son " . 
                                 "<strong>$" . number_format($conversion, 2) . " MXN</strong>";
        } else {
            $mensaje_resultado = "Error: No se pudo obtener la tasa para esta divisa.";
        }
    }
    curl_close($ch);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor a MXN</title>
    <style>
        /* --- ESTÉTICA MINIMALISTA --- */
        :root {
            --bg-color: #b69dc4;
            --card-color: #ffffff;
            --text-color: #333333;
            --accent-color: #2c3e50;
            --border-radius: 8px;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: var(--card-color);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 1.2rem;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #666666;
            font-weight: 500;
        }

        input[type="number"], 
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #51556e;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
            background-color: #aeaaaf;
            outline: none;
            transition: all 0.3s ease;
            color: var(--text-color);
        }

        input[type="number"]:focus,
        select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 2px rgba(57, 25, 56, 0.1);
        }

        button {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #6d3f80;
        }

        .result-box {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background-color: #f7edf7;
            border-left: 4px solid var(--accent-color);
            border-radius: 4px;
            color: var(--accent-color);
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <main class="container">
        <h1>Cambio a Pesos</h1>

        <?php if (!empty($mensaje_resultado)): ?>
            <div class="result-box">
                <?php echo $mensaje_resultado; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="moneda">Selecciona la divisa:</label>
                <select name="moneda" id="moneda">
                    <option value="USD" <?php if($moneda_origen == 'USD') echo 'selected'; ?>>🇺🇸 Dólar (USD)</option>
                    <option value="EUR" <?php if($moneda_origen == 'EUR') echo 'selected'; ?>>🇪🇺 Euro (EUR)</option>
                    <option value="CAD" <?php if($moneda_origen == 'CAD') echo 'selected'; ?>>🇨🇦 Dólar Canadiense (CAD)</option>
                    <option value="GBP" <?php if($moneda_origen == 'GBP') echo 'selected'; ?>>🇬🇧 Libra Esterlina (GBP)</option>
                    <option value="JPY" <?php if($moneda_origen == 'JPY') echo 'selected'; ?>>🇯🇵 Yen Japonés (JPY)</option>
                    <option value="COP" <?php if($moneda_origen == 'COP') echo 'selected'; ?>>🇨🇴 Peso Colombiano (COP)</option>
                    <option value="ARS" <?php if($moneda_origen == 'ARS') echo 'selected'; ?>>🇦🇷 Peso Argentino (ARS)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad a convertir:</label>
                <input type="number" 
                       id="cantidad" 
                       name="cantidad" 
                       step="0.01" 
                       placeholder="0.00" 
                       value="<?php echo htmlspecialchars($cantidad_input); ?>" 
                       required>
            </div>
            
            <button type="submit">Convertir a MXN</button>
        </form>
    </main>

</body>
</html>