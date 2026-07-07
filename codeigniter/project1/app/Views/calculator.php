<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <div class="calculator">
            <div class="calc-header">
            <h1>Pink Calculator</h1>
            <p>soft • pretty • aesthetic</p>
        </div>

            <input type="text" id="display" readonly>

            <div class="buttons">
                <button class="btn btn-clear" onclick="clearDisplay()">C</button>
                <button class="btn btn-op" onclick="deleteLast()">DEL</button>
                <button class="btn btn-op" onclick="appendValue('/')">÷</button>
                <button class="btn btn-op" onclick="appendValue('*')">×</button>

                <button class="btn" onclick="appendValue('7')">7</button>
                <button class="btn" onclick="appendValue('8')">8</button>
                <button class="btn" onclick="appendValue('9')">9</button>
                <button class="btn btn-op" onclick="appendValue('-')">−</button>

                <button class="btn" onclick="appendValue('4')">4</button>
                <button class="btn" onclick="appendValue('5')">5</button>
                <button class="btn" onclick="appendValue('6')">6</button>
                <button class="btn btn-op" onclick="appendValue('+')">+</button>

                <button class="btn" onclick="appendValue('1')">1</button>
                <button class="btn" onclick="appendValue('2')">2</button>
                <button class="btn" onclick="appendValue('3')">3</button>
                <button class="btn btn-equal" onclick="calculateResult()" rowspan="2">=</button>

                <button class="btn zero" onclick="appendValue('0')">0</button>
                <button class="btn" onclick="appendValue('.')">.</button>
            </div>
        </div>
    </div>

    <script src="<?= base_url('js/script.js'); ?>"></script>
</body>
</html>