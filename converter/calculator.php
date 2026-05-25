<?php
require_once 'php/config.php';
require_once 'php/icons.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_fullname'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConvertPro — Calculator</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ===== CALCULATOR ===== */
        .calc-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
        }
        .calc-tab {
            flex: 1;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            background: transparent;
            color: #64748b;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .calc-tab.active {
            background: white;
            color: #2563eb;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .calc-tab:hover:not(.active) { color: #2563eb; }
        .calc-tab svg { width: 16px; height: 16px; }

        .calc-display {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 20px;
            text-align: right;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        .calc-display .expr {
            font-size: 1rem;
            color: #94a3b8;
            min-height: 24px;
            word-break: break-all;
        }
        .calc-display .result {
            font-size: 2.4rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            word-break: break-all;
        }
        .calc-display .result.error {
            color: #dc2626;
            font-size: 1.2rem;
        }

        .calc-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .calc-btn {
            padding: 18px 10px;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            font-family: inherit;
            background: white;
            color: #0f172a;
            border: 1px solid #e2e8f0;
        }
        .calc-btn:hover { background: #f1f5f9; transform: translateY(-1px); }
        .calc-btn:active { transform: translateY(0); }
        .calc-btn.op {
            background: #f8fafc;
            color: #2563eb;
            font-size: 1.2rem;
        }
        .calc-btn.op:hover { background: #eff6ff; }
        .calc-btn.fn {
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.82rem;
        }
        .calc-btn.fn:hover { background: #e2e8f0; }
        .calc-btn.equals {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: transparent;
        }
        .calc-btn.equals:hover {
            box-shadow: 0 4px 14px rgba(102,126,234,0.3);
        }
        .calc-btn.clear {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }
        .calc-btn.clear:hover { background: #fee2e2; }

        .calc-grid.sci {
            grid-template-columns: repeat(5, 1fr);
        }
        .calc-grid.sci .calc-btn {
            padding: 14px 8px;
            font-size: 0.85rem;
        }
        .calc-grid.sci .calc-btn.op { font-size: 1rem; }

        .calc-section { display: none; }
        .calc-section.active { display: block; }

        #sciSection .calc-grid {
            grid-template-columns: repeat(5, 1fr);
        }
        #sciSection .calc-btn {
            padding: 14px 8px;
            font-size: 0.85rem;
        }

        /* Dark mode for calculator */
        [data-theme="dark"] .calc-tabs { background: #1e293b; }
        [data-theme="dark"] .calc-tab.active { background: #334155; color: #818cf8; }
        [data-theme="dark"] .calc-tab { color: #94a3b8; }
        [data-theme="dark"] .calc-tab:hover:not(.active) { color: #818cf8; }
        [data-theme="dark"] .calc-display { background: #0f172a; border-color: #475569; }
        [data-theme="dark"] .calc-display .result { color: #e2e8f0; }
        [data-theme="dark"] .calc-btn { background: #1e293b; border-color: #334155; color: #e2e8f0; }
        [data-theme="dark"] .calc-btn:hover { background: #334155; }
        [data-theme="dark"] .calc-btn.op { background: #0f172a; color: #818cf8; }
        [data-theme="dark"] .calc-btn.op:hover { background: #1e293b; }
        [data-theme="dark"] .calc-btn.fn { background: #0f172a; color: #94a3b8; }
        [data-theme="dark"] .calc-btn.fn:hover { background: #1e293b; }
        [data-theme="dark"] .calc-btn.equals { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        [data-theme="dark"] .calc-btn.clear { background: #450a0a; border-color: #7f1d1d; color: #fca5a5; }
        [data-theme="dark"] .calc-btn.clear:hover { background: #7f1d1d !important; }

        /* Responsive */
        @media (max-width: 600px) {
            .calc-grid { gap: 6px; }
            .calc-btn { padding: 14px 6px; font-size: 0.9rem; }
            .calc-display .result { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <div class="container fade-in">
        <div class="card" style="padding: 36px; max-width: 560px; margin: 0 auto;">
            <!-- Navbar -->
            <div class="navbar" style="margin-bottom: 20px; padding-bottom: 16px;">
                <a href="index.php" class="nav-brand">
                    <span class="brand-icon"><?php echo icon_refresh(); ?></span>
                    ConvertPro
                </a>
                <div class="nav-links">
                    <a href="converter.php" class="btn btn-outline btn-small"><?php echo icon_grid(); ?> Converter</a>
                    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode" id="themeBtn">🌙</button>
                </div>
            </div>

            <!-- Tabs -->
            <div class="calc-tabs">
                <button class="calc-tab active" onclick="switchCalc('basic', this)"><?php echo icon_grid(); ?> Basic</button>
                <button class="calc-tab" onclick="switchCalc('sci', this)"><?php echo icon_zap(); ?> Scientific</button>
            </div>

            <!-- Display -->
            <div class="calc-display">
                <div class="expr" id="calcExpr">&nbsp;</div>
                <div class="result" id="calcResult">0</div>
            </div>

            <!-- Basic Calculator -->
            <div id="basicSection" class="calc-section active">
                <div class="calc-grid">
                    <button class="calc-btn clear" onclick="calcClear()">AC</button>
                    <button class="calc-btn fn" onclick="calcBackspace()">⌫</button>
                    <button class="calc-btn fn" onclick="calcPercent()">%</button>
                    <button class="calc-btn op" onclick="calcOp('/')">÷</button>

                    <button class="calc-btn" onclick="calcNum('7')">7</button>
                    <button class="calc-btn" onclick="calcNum('8')">8</button>
                    <button class="calc-btn" onclick="calcNum('9')">9</button>
                    <button class="calc-btn op" onclick="calcOp('*')">×</button>

                    <button class="calc-btn" onclick="calcNum('4')">4</button>
                    <button class="calc-btn" onclick="calcNum('5')">5</button>
                    <button class="calc-btn" onclick="calcNum('6')">6</button>
                    <button class="calc-btn op" onclick="calcOp('-')">−</button>

                    <button class="calc-btn" onclick="calcNum('1')">1</button>
                    <button class="calc-btn" onclick="calcNum('2')">2</button>
                    <button class="calc-btn" onclick="calcNum('3')">3</button>
                    <button class="calc-btn op" onclick="calcOp('+')">+</button>

                    <button class="calc-btn fn" onclick="calcToggleSign()">±</button>
                    <button class="calc-btn" onclick="calcNum('0')">0</button>
                    <button class="calc-btn" onclick="calcDot()">.</button>
                    <button class="calc-btn equals" onclick="calcEquals()">=</button>
                </div>
            </div>

            <!-- Scientific Calculator -->
            <div id="sciSection" class="calc-section">
                <div class="calc-grid" style="grid-template-columns: repeat(5, 1fr);">
                    <button class="calc-btn fn" onclick="sciFn('sin')">sin</button>
                    <button class="calc-btn fn" onclick="sciFn('cos')">cos</button>
                    <button class="calc-btn fn" onclick="sciFn('tan')">tan</button>
                    <button class="calc-btn fn" onclick="sciFn('log')">log</button>
                    <button class="calc-btn fn" onclick="sciFn('ln')">ln</button>

                    <button class="calc-btn fn" onclick="sciFn('sqrt')">√</button>
                    <button class="calc-btn fn" onclick="sciFn('square')">x²</button>
                    <button class="calc-btn fn" onclick="sciFn('cube')">x³</button>
                    <button class="calc-btn fn" onclick="sciFn('inv')">1/x</button>
                    <button class="calc-btn fn" onclick="sciFn('exp')">eˣ</button>

                    <button class="calc-btn fn" onclick="sciPi()">π</button>
                    <button class="calc-btn fn" onclick="sciE()">e</button>
                    <button class="calc-btn fn" onclick="sciFn('fact')">n!</button>
                    <button class="calc-btn op" onclick="calcOp('^')">xʸ</button>
                    <button class="calc-btn op" onclick="calcOp('%')">mod</button>

                    <button class="calc-btn clear" onclick="calcClear()">AC</button>
                    <button class="calc-btn fn" onclick="calcBackspace()">⌫</button>
                    <button class="calc-btn fn" onclick="calcPercent()">%</button>
                    <button class="calc-btn op" onclick="calcOp('/')">÷</button>

                    <button class="calc-btn" onclick="calcNum('7')">7</button>
                    <button class="calc-btn" onclick="calcNum('8')">8</button>
                    <button class="calc-btn" onclick="calcNum('9')">9</button>
                    <button class="calc-btn op" onclick="calcOp('*')">×</button>

                    <button class="calc-btn" onclick="calcNum('4')">4</button>
                    <button class="calc-btn" onclick="calcNum('5')">5</button>
                    <button class="calc-btn" onclick="calcNum('6')">6</button>
                    <button class="calc-btn op" onclick="calcOp('-')">−</button>

                    <button class="calc-btn" onclick="calcNum('1')">1</button>
                    <button class="calc-btn" onclick="calcNum('2')">2</button>
                    <button class="calc-btn" onclick="calcNum('3')">3</button>
                    <button class="calc-btn op" onclick="calcOp('+')">+</button>

                    <button class="calc-btn fn" onclick="calcToggleSign()">±</button>
                    <button class="calc-btn" onclick="calcNum('0')">0</button>
                    <button class="calc-btn" onclick="calcDot()">.</button>
                    <button class="calc-btn fn" onclick="calcParen('(')">(</button>
                    <button class="calc-btn fn" onclick="calcParen(')')">)</button>

                    <button class="calc-btn equals" style="grid-column: span 5;" onclick="calcEquals()">=</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let calcDisplay = '0';
        let calcExpression = '';
        let calcJustEvaluated = false;

        function updateCalcDisplay() {
            document.getElementById('calcResult').textContent = calcDisplay;
            document.getElementById('calcResult').className = 'result';
            document.getElementById('calcExpr').textContent = calcExpression || '\u00A0';
        }

        function calcNum(n) {
            if (calcJustEvaluated) {
                calcDisplay = n;
                calcExpression = '';
                calcJustEvaluated = false;
            } else {
                calcDisplay = calcDisplay === '0' ? n : calcDisplay + n;
            }
            updateCalcDisplay();
        }

        function calcDot() {
            if (calcJustEvaluated) {
                calcDisplay = '0.';
                calcExpression = '';
                calcJustEvaluated = false;
                updateCalcDisplay();
                return;
            }
            if (!calcDisplay.includes('.')) {
                calcDisplay += '.';
            }
            updateCalcDisplay();
        }

        function calcOp(op) {
            calcJustEvaluated = false;
            calcExpression = calcDisplay + ' ' + op + ' ';
            calcDisplay = '0';
            updateCalcDisplay();
        }

        function calcPercent() {
            const val = parseFloat(calcDisplay) / 100;
            calcDisplay = String(val);
            calcJustEvaluated = true;
            updateCalcDisplay();
        }

        function calcToggleSign() {
            calcDisplay = calcDisplay.startsWith('-') ? calcDisplay.slice(1) : '-' + calcDisplay;
            updateCalcDisplay();
        }

        function calcBackspace() {
            if (calcDisplay.length > 1) {
                calcDisplay = calcDisplay.slice(0, -1);
            } else {
                calcDisplay = '0';
            }
            updateCalcDisplay();
        }

        function calcClear() {
            calcDisplay = '0';
            calcExpression = '';
            calcJustEvaluated = false;
            document.getElementById('calcResult').className = 'result';
            updateCalcDisplay();
        }

        function calcParen(p) {
            calcDisplay = calcDisplay === '0' ? p : calcDisplay + p;
            calcJustEvaluated = false;
            updateCalcDisplay();
        }

        function calcEquals() {
            try {
                let expr = calcExpression + calcDisplay;
                let sanitized = expr
                    .replace(/×/g, '*')
                    .replace(/÷/g, '/')
                    .replace(/−/g, '-')
                    .replace(/mod/g, '%')
                    .replace(/\^/g, '**');
                
                // Evaluate safely
                let result = Function('"use strict"; return (' + sanitized + ')')();
                
                if (!isFinite(result)) {
                    calcDisplay = 'Error';
                    document.getElementById('calcResult').className = 'result error';
                } else {
                    calcDisplay = String(parseFloat(result.toFixed(10)));
                }
                calcExpression = expr + ' =';
                calcJustEvaluated = true;
                updateCalcDisplay();
            } catch (e) {
                calcDisplay = 'Error';
                document.getElementById('calcResult').className = 'result error';
                updateCalcDisplay();
            }
        }

        // Scientific functions
        function sciFn(fn) {
            const val = parseFloat(calcDisplay);
            if (isNaN(val)) return;
            let result;
            switch (fn) {
                case 'sin': result = Math.sin(val * Math.PI / 180); break;
                case 'cos': result = Math.cos(val * Math.PI / 180); break;
                case 'tan': result = Math.tan(val * Math.PI / 180); break;
                case 'log': result = Math.log10(val); break;
                case 'ln': result = Math.log(val); break;
                case 'sqrt': result = Math.sqrt(val); break;
                case 'square': result = val * val; break;
                case 'cube': result = val * val * val; break;
                case 'inv': result = 1 / val; break;
                case 'exp': result = Math.exp(val); break;
                case 'fact': 
                    if (val < 0 || !Number.isInteger(val)) { 
                        calcDisplay = 'Error'; 
                        document.getElementById('calcResult').className = 'result error';
                        updateCalcDisplay(); 
                        return; 
                    }
                    result = factorial(val); 
                    break;
                default: return;
            }
            if (!isFinite(result)) {
                calcDisplay = 'Error';
                document.getElementById('calcResult').className = 'result error';
            } else {
                calcDisplay = String(parseFloat(result.toFixed(10)));
            }
            calcExpression = fn + '(' + val + ')';
            calcJustEvaluated = true;
            updateCalcDisplay();
        }

        function factorial(n) {
            if (n <= 1) return 1;
            let r = 1;
            for (let i = 2; i <= n; i++) r *= i;
            return r;
        }

        function sciPi() {
            calcDisplay = String(Math.PI);
            calcJustEvaluated = true;
            updateCalcDisplay();
        }

        function sciE() {
            calcDisplay = String(Math.E);
            calcJustEvaluated = true;
            updateCalcDisplay();
        }

        // Tab switching
        function switchCalc(mode, btn) {
            document.querySelectorAll('.calc-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.calc-section').forEach(s => s.classList.remove('active'));
            document.getElementById(mode + 'Section').classList.add('active');
            calcClear();
        }

        // Keyboard support
        document.addEventListener('keydown', function(e) {
            const key = e.key;
            if (key >= '0' && key <= '9') { calcNum(key); }
            else if (key === '.') { calcDot(); }
            else if (key === '+' || key === '-' || key === '*' || key === '/') { calcOp(key); }
            else if (key === 'Enter' || key === '=') { e.preventDefault(); calcEquals(); }
            else if (key === 'Backspace') { e.preventDefault(); calcBackspace(); }
            else if (key === 'Escape') { calcClear(); }
        });

        // Dark mode
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme');
            const btn = document.getElementById('themeBtn');
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                if (btn) btn.textContent = '☀️';
            } else {
                if (btn) btn.textContent = '🌙';
            }
        });
        function toggleTheme() {
            const html = document.documentElement;
            const btn = document.getElementById('themeBtn');
            if (html.getAttribute('data-theme') === 'dark') {
                html.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                if (btn) btn.textContent = '🌙';
            } else {
                html.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                if (btn) btn.textContent = '☀️';
            }
        }
        updateCalcDisplay();
    </script>
</body>
</html>