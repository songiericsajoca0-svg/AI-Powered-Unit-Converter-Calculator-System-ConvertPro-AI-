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
    <title>ConvertPro — Unit Converter</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container fade-in">
        <div class="card" style="padding: 36px;">
            <!-- Navbar -->
            <div class="navbar">
                <a href="index.php" class="nav-brand">
                    <span class="brand-icon"><?php echo icon_refresh(); ?></span>
                    ConvertPro
                </a>
                <div class="nav-links">
                    <a href="calculator.php" class="btn btn-outline btn-small"><?php echo icon_zap(); ?> Calc</a>
                    <a href="users.php" class="btn btn-outline btn-small"><?php echo icon_user(); ?> Users</a>
                    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode" id="themeBtn">🌙</button>
                    <span id="userDisplay">
                    <?php if ($isLoggedIn): ?>
                    <span class="user-info">
                        <?php echo icon_user(); ?> <?php echo htmlspecialchars($userName); ?>
                        <button onclick="handleLogout()" class="btn btn-danger btn-small"><?php echo icon_logout(); ?> Logout</button>
                    </span>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-primary btn-small"><?php echo icon_lock(); ?> Sign In</a>
                    <a href="register.php" class="btn btn-outline btn-small"><?php echo icon_user(); ?> Register</a>
                    <?php endif; ?>
                    </span>
                </div>
            </div>

            <?php if (!$isLoggedIn): ?>
            <div class="protected-note">
                <?php echo icon_lock(); ?> Please <a href="login.php">sign in</a> or <a href="register.php">create an account</a> to use the converter tools.
            </div>
            <div id="converterContent" style="opacity:0.5;pointer-events:none;">
            <?php else: ?>
            <div id="converterContent">
            <?php endif; ?>

                <div class="header" style="margin-bottom: 24px;">
                    <span class="category-badge"><?php echo icon_zap(); ?> PROFESSIONAL TOOL</span>
                    <h2 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 4px;">Unit Converter</h2>
                    <p>Select a category and enter a value to convert instantly</p>
                </div>

                <!-- 🧠 AI Smart Input -->
                <div class="ai-box">
                    <div class="ai-box-header">
                        <span class="ai-badge">🧠 AI SMART INPUT</span>
                        <span style="font-size:0.75rem;color:#94a3b8;">Type naturally, we'll figure it out</span>
                    </div>
                    <div class="ai-input-row">
                        <input type="text" id="aiSmartInput" placeholder='Try: "100 dollars to peso" or "36.5 c to f" or "What is 15% of 2000?"' onkeydown="if(event.key==='Enter')handleAISmartInput()">
                        <button class="btn btn-primary" onclick="handleAISmartInput()" style="padding:12px 20px;white-space:nowrap;">🤖 Convert</button>
                        <button class="theme-toggle" onclick="startVoiceInput()" title="Voice Input" id="voiceBtn" style="width:44px;height:44px;font-size:1.2rem;">🎤</button>
                    </div>
                    <div id="aiResult" class="ai-result" style="display:none;"></div>
                </div>

                <!-- Quick Links -->
                <div class="quick-links">
                    <button class="quick-link active" onclick="loadConverterFromLink('length', this)"><?php echo icon_ruler(); ?> Length</button>
                    <button class="quick-link" onclick="loadConverterFromLink('weight', this)"><?php echo icon_weight(); ?> Weight</button>
                    <button class="quick-link" onclick="loadConverterFromLink('temperature', this)"><?php echo icon_thermometer(); ?> Temperature</button>
                    <button class="quick-link" onclick="loadConverterFromLink('volume', this)"><?php echo icon_droplet(); ?> Volume</button>
                    <button class="quick-link" onclick="loadConverterFromLink('area', this)"><?php echo icon_grid(); ?> Area</button>
                    <button class="quick-link" onclick="loadConverterFromLink('speed', this)"><?php echo icon_zap(); ?> Speed</button>
                    <button class="quick-link" onclick="loadConverterFromLink('time', this)"><?php echo icon_clock(); ?> Time</button>
                    <button class="quick-link" onclick="loadConverterFromLink('data', this)"><?php echo icon_hard_drive(); ?> Data</button>
                    <button class="quick-link" onclick="loadConverterFromLink('currency', this)"><?php echo icon_dollar(); ?> Currency</button>
                </div>

                <div class="category-select-wrapper">
                    <label for="categorySelect">Category:</label>
                    <select id="categorySelect" onchange="loadConverter()">
                        <option value="length"><?php echo icon_ruler(); ?> Length & Distance</option>
                        <option value="weight"><?php echo icon_weight(); ?> Weight & Mass</option>
                        <option value="temperature"><?php echo icon_thermometer(); ?> Temperature</option>
                        <option value="volume"><?php echo icon_droplet(); ?> Volume</option>
                        <option value="area"><?php echo icon_grid(); ?> Area</option>
                        <option value="speed"><?php echo icon_zap(); ?> Speed</option>
                        <option value="time"><?php echo icon_clock(); ?> Time</option>
                        <option value="data"><?php echo icon_hard_drive(); ?> Data Storage</option>
                        <option value="currency"><?php echo icon_dollar(); ?> Currency</option>
                    </select>
                </div>

                <!-- 💡 Smart Suggestions -->
                <div class="suggestions-box" id="suggestionsBox">
                    <div class="suggestions-header">💡 Quick Suggestions</div>
                    <div class="suggestions-list" id="suggestionsList"></div>
                </div>

                <div class="converter-box">
                    <h2 id="converterTitle">Length Converter</h2>
                    <p id="converterDesc">Convert between different units of length and distance.</p>
                    <div class="converter-row">
                        <input type="number" id="inputValue" value="1" step="any" oninput="performConversion()" placeholder="Enter value">
                        <select id="fromUnit" onchange="performConversion()"></select>
                        <span class="swap-btn" onclick="swapUnits()" title="Swap units"><?php echo icon_swap(); ?></span>
                        <select id="toUnit" onchange="performConversion()"></select>
                    </div>
                    <div class="converter-result">
                        <div class="result-value" id="resultValue">1</div>
                        <div class="result-label" id="resultLabel">Kilometer (km)</div>
                    </div>
                </div>

                <?php if ($isLoggedIn): ?>
                <div class="history-panel">
                    <h3>
                        <?php echo icon_clock(); ?> Conversion History
                        <span style="margin-left:auto;display:flex;gap:6px;">
                            <button onclick="exportHistory('csv')" class="btn btn-outline btn-small" style="font-size:0.72rem;">📄 CSV</button>
                            <button onclick="exportHistory('pdf')" class="btn btn-outline btn-small" style="font-size:0.72rem;">📑 PDF</button>
                        </span>
                    </h3>
                    <div class="history-list" id="historyList">
                        <div style="padding:12px;text-align:center;color:#94a3b8;font-size:0.8rem;">Loading...</div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="reference-box">
                    <h3><?php echo icon_book_open(); ?> Quick Reference</h3>
                    <p>This converter supports <strong>9 categories</strong> with over <strong>70+ units</strong> including Length, Weight, Temperature, Volume, Area, Speed, Time, Data Storage, and Currency. Simply select a category, choose your units, and start converting in real-time.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        const categoryInfo = {
            length: { title: 'Length Converter', desc: 'Convert between different units of length and distance.' },
            weight: { title: 'Weight Converter', desc: 'Convert between different units of weight and mass.' },
            temperature: { title: 'Temperature Converter', desc: 'Convert between Celsius, Fahrenheit, and Kelvin.' },
            volume: { title: 'Volume Converter', desc: 'Convert between different units of volume.' },
            area: { title: 'Area Converter', desc: 'Convert between different units of area.' },
            speed: { title: 'Speed Converter', desc: 'Convert between different units of speed.' },
            time: { title: 'Time Converter', desc: 'Convert between different units of time.' },
            data: { title: 'Data Storage Converter', desc: 'Convert between different units of data storage.' },
            currency: { title: 'Currency Converter', desc: 'Convert between different world currencies.' }
        };

        function loadConverterFromLink(category, btn) {
            document.querySelectorAll('.quick-link').forEach(el => el.classList.remove('active'));
            if (btn) btn.classList.add('active');
            const select = document.getElementById('categorySelect');
            if (select) select.value = category;
            loadConverter(category);
        }

        const originalLoadConverter = window.loadConverter;
        window.loadConverter = function(category) {
            const select = document.getElementById('categorySelect');
            const cat = category || (select ? select.value : 'length');
            const info = categoryInfo[cat] || categoryInfo.length;
            const titleEl = document.getElementById('converterTitle');
            const descEl = document.getElementById('converterDesc');
            if (titleEl) titleEl.textContent = info.title;
            if (descEl) descEl.textContent = info.desc;
            if (typeof originalLoadConverter === 'function') {
                originalLoadConverter(cat);
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            loadTheme();
            const phpLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
            if (phpLoggedIn) {
                currentUser = {
                    id: <?php echo $isLoggedIn ? $_SESSION['user_id'] : 'null'; ?>,
                    fullname: '<?php echo $isLoggedIn ? addslashes($_SESSION['user_fullname']) : ''; ?>',
                    email: '<?php echo $isLoggedIn ? addslashes($_SESSION['user_email']) : ''; ?>'
                };
                updateUserDisplay();
                loadConverter('length');
                loadHistory();
                loadSuggestions();
            }
        });
    </script>
</body>
</html>