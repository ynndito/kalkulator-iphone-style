<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kalkulator iPhone Style</title>
<style>
  body {
    background: #1c1c1e;
    font-family: 'Helvetica Neue', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .calc-container {
    position: relative;
    width: 320px;
    border-radius: 30px;
    background: #000;
    box-shadow: 0 0 20px rgba(0,0,0,0.6);
    overflow: hidden;
    transition: height 0.3s ease, transform 0.3s ease;
  }
  .calc-header {
    background: #1c1c1e;
    padding: 10px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
  }
  .calc-header button {
    border: none;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    margin-left: 5px;
    cursor: pointer;
  }
  .close { background: #ff3b30; }
  .minimize { background: #ffcc00; }

  .calc-screen {
    background: #000;
    color: white;
    text-align: right;
    font-size: 48px;
    padding: 20px;
    min-height: 80px;
    overflow-x: auto;
  }
  .buttons {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
  }
  button {
    font-size: 24px;
    border: none;
    margin: 5px;
    border-radius: 50%;
    height: 70px;
    width: 70px;
    cursor: pointer;
    transition: 0.2s;
  }
  .btn-gray { background: #a5a5a5; color: #000; }
  .btn-dark { background: #333; color: #fff; }
  .btn-orange { background: #ff9500; color: #fff; }
  button:active { opacity: 0.7; }
  .hidden { height: 40px !important; overflow: hidden !important; transform: scale(0.95); }
</style>
</head>
<body>

<?php
$result = "";
if (isset($_POST['expression'])) {
  $exp = $_POST['expression'];
  $exp = str_replace(['÷','×'], ['/','*'], $exp);

  // ✅ perbaikan delimiter regex
  if (preg_match('#^[0-9+\-*/(). ]+$#', $exp)) {
    try {
      $result = eval("return ($exp);");
    } catch (Throwable $e) {
      $result = "Error";
    }
  } else {
    $result = "Invalid";
  }
}
?>

<div class="calc-container" id="calcBox">
  <div class="calc-header">
    <button class="close" title="Tutup" onclick="closeCalc()"></button>
    <button class="minimize" title="Minimize" onclick="toggleMinimize()"></button>
  </div>

  <div class="calc-screen" id="display">
    <?php echo $result ?: '0'; ?>
  </div>

  <form method="post" id="calcForm">
    <input type="hidden" name="expression" id="expression" value="<?php echo isset($_POST['expression']) ? htmlspecialchars($_POST['expression']) : ''; ?>">
  </form>

  <div class="buttons">
    <button type="button" class="btn-gray" onclick="clearDisplay()">AC</button>
    <button type="button" class="btn-gray" onclick="append('(')">(</button>
    <button type="button" class="btn-gray" onclick="append(')')">)</button>
    <button type="button" class="btn-orange" onclick="append('÷')">÷</button>

    <button type="button" class="btn-dark" onclick="append('7')">7</button>
    <button type="button" class="btn-dark" onclick="append('8')">8</button>
    <button type="button" class="btn-dark" onclick="append('9')">9</button>
    <button type="button" class="btn-orange" onclick="append('×')">×</button>

    <button type="button" class="btn-dark" onclick="append('4')">4</button>
    <button type="button" class="btn-dark" onclick="append('5')">5</button>
    <button type="button" class="btn-dark" onclick="append('6')">6</button>
    <button type="button" class="btn-orange" onclick="append('-')">−</button>

    <button type="button" class="btn-dark" onclick="append('1')">1</button>
    <button type="button" class="btn-dark" onclick="append('2')">2</button>
    <button type="button" class="btn-dark" onclick="append('3')">3</button>
    <button type="button" class="btn-orange" onclick="append('+')">+</button>

    <button type="button" class="btn-dark" style="grid-column: span 2; border-radius: 35px;" onclick="append('0')">0</button>
    <button type="button" class="btn-dark" onclick="append('.')">.</button>
    <button type="button" class="btn-orange" onclick="calculate()">=</button>
  </div>
</div>

<script>
let display = document.getElementById("display");
let expressionInput = document.getElementById("expression");
let expression = expressionInput.value || "";

function append(value) {
  expression += value;
  expressionInput.value = expression;
  display.innerText = expression;
}

function clearDisplay() {
  expression = "";
  expressionInput.value = "";
  display.innerText = "0";
}

function calculate() {
  expressionInput.value = expression;
  document.getElementById("calcForm").submit();
}

function toggleMinimize() {
  document.getElementById("calcBox").classList.toggle("hidden");
}

function closeCalc() {
  document.getElementById("calcBox").style.display = "none";
}
</script>

</body>
</html>
