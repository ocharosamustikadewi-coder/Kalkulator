<?php
$hasil = "";
$input = "";

if (isset($_POST['input'])) {
    $input = $_POST['input'];

    // Amankan ekspresi agar hanya karakter valid yang bisa dieksekusi
    if (preg_match('/^[0-9+\-*\/().% ]+$/', $input)) {
        // Ubah persen (%) jadi /100 agar bisa dihitung PHP
        $safeInput = str_replace('%', '/100', $input);
        try {
            $hasil = eval("return $safeInput;");
        } catch (Throwable $e) {
            $hasil = "Error";
        }
    } else {
        $hasil = "Error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
    .calculator {
        background: #161b22;
        border-radius: 30px;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.6);
        width: 380px;
        padding: 25px;
    }
    .display {
        background: #000;
        color: #00ff99;
        font-size: 36px;
        padding: 20px;
        border-radius: 15px;
        text-align: right;
        overflow-x: auto;
        margin-bottom: 20px;
        font-family: 'Courier New', monospace;
    }
    .buttons {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-gap: 12px;
    }
    button {
        height: 70px;
        border: none;
        border-radius: 15px;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }
    .number {
        background: #2b2f36;
        color: #fff;
    }
    .number:hover {
        background: #3c424d;
    }
    .operator {
        background: #00bfa6;
        color: #fff;
    }
    .operator:hover {
        background: #00a891;
    }
    .paren {
        background: #1976d2;
        color: #fff;
    }
    .paren:hover {
        background: #1565c0;
    }
    .equal {
        background: #ff8f00;
        color: white;
        grid-column: span 2;
    }
    .equal:hover {
        background: #ff7800;
    }
    .clear {
        background: #d32f2f;
        color: white;
    }
    .clear:hover {
        background: #b71c1c;
    }
</style>
</head>
<body>

<div class="calculator">
    <form method="post" id="calcForm">
        <div class="display" id="display"><?= $hasil !== "" ? $hasil : "0" ?></div>
        <input type="hidden" name="input" id="inputField" value="">
        <div class="buttons">
            <button type="button" class="clear" onclick="clearDisplay()">C</button>
            <button type="button" class="paren" onclick="appendChar('(')">(</button>
            <button type="button" class="paren" onclick="appendChar(')')">)</button>
            <button type="button" class="operator" onclick="appendOperator('/')">÷</button>

            <button type="button" class="number" onclick="appendChar('7')">7</button>
            <button type="button" class="number" onclick="appendChar('8')">8</button>
            <button type="button" class="number" onclick="appendChar('9')">9</button>
            <button type="button" class="operator" onclick="appendOperator('*')">×</button>

            <button type="button" class="number" onclick="appendChar('4')">4</button>
            <button type="button" class="number" onclick="appendChar('5')">5</button>
            <button type="button" class="number" onclick="appendChar('6')">6</button>
            <button type="button" class="operator" onclick="appendOperator('-')">−</button>

            <button type="button" class="number" onclick="appendChar('1')">1</button>
            <button type="button" class="number" onclick="appendChar('2')">2</button>
            <button type="button" class="number" onclick="appendChar('3')">3</button>
            <button type="button" class="operator" onclick="appendOperator('+')">+</button>

            <button type="button" class="number" onclick="appendChar('0')">0</button>
            <button type="button" class="number" onclick="appendChar('.')">.</button>
            <button type="button" class="operator" onclick="appendOperator('%')">%</button>
            <button type="submit" class="equal">=</button>
        </div>
    </form>
</div>

<script>
    const display = document.getElementById('display');
    const inputField = document.getElementById('inputField');
    let currentInput = "";

    function appendChar(ch) {
        currentInput += ch;
        display.textContent = currentInput;
        inputField.value = currentInput;
    }

    function appendOperator(op) {
        if (currentInput === "" && op === '-') {
            currentInput += op; // izinkan negatif di awal
        } else if (currentInput !== "" && !isOperator(currentInput.slice(-1))) {
            currentInput += op;
        }
        display.textContent = currentInput;
        inputField.value = currentInput;
    }

    function isOperator(ch) {
        return ['+', '-', '*', '/', '%'].includes(ch);
    }

    function clearDisplay() {
        currentInput = "";
        display.textContent = "0";
        inputField.value = "";
    }
</script>

</body>
</html>
