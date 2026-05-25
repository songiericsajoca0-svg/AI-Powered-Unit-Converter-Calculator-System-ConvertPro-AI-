// ===== API BASE URL =====
const API_BASE = 'php';

// ===== USER AUTHENTICATION (PHP Backend) =====

let currentUser = null;

function getCurrentUser() {
    return currentUser;
}

function isLoggedIn() {
    return currentUser !== null;
}

// ===== DARK MODE =====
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

function loadTheme() {
    const theme = localStorage.getItem('theme');
    const btn = document.getElementById('themeBtn');
    if (theme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        if (btn) btn.textContent = '☀️';
    } else {
        if (btn) btn.textContent = '🌙';
    }
}

// ===== CONVERSION HISTORY =====
async function saveConversion(category, fromUnit, toUnit, inputValue, resultValue) {
    if (!currentUser) return;
    try {
        await fetch(`${API_BASE}/save_history.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                category: category,
                from_unit: fromUnit,
                to_unit: toUnit,
                input_value: inputValue,
                result_value: resultValue
            })
        });
    } catch (e) {
        console.error('Failed to save history:', e);
    }
}

async function loadHistory() {
    const container = document.getElementById('historyList');
    if (!container) return;
    
    try {
        const response = await fetch(`${API_BASE}/save_history.php`);
        const data = await response.json();
        
        if (data.success && data.history.length > 0) {
            container.innerHTML = '';
            data.history.forEach(item => {
                const time = new Date(item.created_at);
                const timeStr = time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                container.innerHTML += `
                    <div class="history-item">
                        <span class="h-category">${item.category}</span>
                        <span class="h-detail">${item.input_value} ${item.from_unit} → ${item.result_value} ${item.to_unit}</span>
                        <span class="h-time">${timeStr}</span>
                    </div>
                `;
            });
        } else {
            container.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;font-size:0.8rem;">No conversions yet</div>';
        }
    } catch (e) {
        console.error('Failed to load history:', e);
    }
}

// ===== CHECK SESSION ON LOAD =====
async function checkSession() {
    try {
        const response = await fetch(`${API_BASE}/check_session.php`);
        const data = await response.json();
        if (data.logged_in) {
            currentUser = data.user;
        } else {
            currentUser = null;
        }
        updateUserDisplay();
        return data.logged_in;
    } catch (error) {
        console.error('Session check failed:', error);
        currentUser = null;
        return false;
    }
}

// ===== REGISTER =====
async function handleRegister(event) {
    event.preventDefault();

    const fullname = document.getElementById('fullname').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    // Validate
    if (!fullname || !email || !password || !confirmPassword) {
        showAlert('registerAlert', 'Please fill in all fields.', 'error');
        return;
    }

    if (password !== confirmPassword) {
        showAlert('registerAlert', 'Passwords do not match.', 'error');
        return;
    }

    if (password.length < 6) {
        showAlert('registerAlert', 'Password must be at least 6 characters.', 'error');
        return;
    }

    try {
        const response = await fetch(`${API_BASE}/register.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ fullname, email, password })
        });

        const data = await response.json();

        if (data.success) {
            currentUser = data.user;
            showAlert('registerAlert', 'Registration successful! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = 'converter.php';
            }, 1000);
        } else {
            showAlert('registerAlert', data.message, 'error');
        }
    } catch (error) {
        showAlert('registerAlert', 'Connection error. Please try again.', 'error');
    }
}

// ===== LOGIN =====
async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    if (!email || !password) {
        showAlert('loginAlert', 'Please fill in all fields.', 'error');
        return;
    }

    try {
        const response = await fetch(`${API_BASE}/login.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (data.success) {
            currentUser = data.user;
            showAlert('loginAlert', 'Login successful! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = 'converter.php';
            }, 1000);
        } else {
            showAlert('loginAlert', data.message, 'error');
        }
    } catch (error) {
        showAlert('loginAlert', 'Connection error. Please try again.', 'error');
    }
}

// ===== LOGOUT =====
async function handleLogout() {
    try {
        await fetch(`${API_BASE}/logout.php`, {
            method: 'POST'
        });
        currentUser = null;
        window.location.href = 'index.php';
    } catch (error) {
        console.error('Logout failed:', error);
        currentUser = null;
        window.location.href = 'index.php';
    }
}

// ===== ALERT HELPER =====
function showAlert(elementId, message, type) {
    const alert = document.getElementById(elementId);
    if (!alert) return;

    alert.textContent = message;
    alert.className = 'alert';
    alert.classList.add(type === 'success' ? 'alert-success' : 'alert-error');
    alert.style.display = 'block';
}

// ===== CONVERTER FUNCTIONS =====

const conversionRates = {
    length: {
        meter: 1,
        kilometer: 0.001,
        centimeter: 100,
        millimeter: 1000,
        mile: 0.000621371,
        yard: 1.09361,
        foot: 3.28084,
        inch: 39.3701
    },
    weight: {
        kilogram: 1,
        gram: 1000,
        milligram: 1000000,
        pound: 2.20462,
        ounce: 35.274,
        ton: 0.001
    },
    temperature: {
        celsius: 'celsius',
        fahrenheit: 'fahrenheit',
        kelvin: 'kelvin'
    },
    volume: {
        liter: 1,
        milliliter: 1000,
        gallon: 0.264172,
        quart: 1.05669,
        pint: 2.11338,
        cup: 4.22675,
        fluid_ounce: 33.814
    },
    area: {
        square_meter: 1,
        square_kilometer: 0.000001,
        square_mile: 3.861e-7,
        square_yard: 1.19599,
        square_foot: 10.7639,
        square_inch: 1550,
        hectare: 0.0001,
        acre: 0.000247105
    },
    speed: {
        meter_per_second: 1,
        kilometer_per_hour: 3.6,
        mile_per_hour: 2.23694,
        knot: 1.94384,
        foot_per_second: 3.28084
    },
    time: {
        second: 1,
        minute: 1 / 60,
        hour: 1 / 3600,
        day: 1 / 86400,
        week: 1 / 604800,
        month: 1 / 2592000,
        year: 1 / 31536000
    },
    data: {
        byte: 1,
        kilobyte: 0.001,
        megabyte: 0.000001,
        gigabyte: 1e-9,
        terabyte: 1e-12,
        bit: 8,
        kilobyte_binary: 0.0009765625,
        megabyte_binary: 9.536743e-7,
        gigabyte_binary: 9.313226e-10
    },
    currency: {
        usd: 1,
        eur: 0.92,
        gbp: 0.79,
        jpy: 151.5,
        cad: 1.36,
        aud: 1.53,
        chf: 0.88,
        cny: 7.24,
        inr: 83.1,
        php: 56.3,
        krw: 1320,
        sgd: 1.34,
        myr: 4.68,
        thb: 36.2,
        vnd: 25450,
        idr: 15850,
        btc: 0.000015
    }
};

const unitLabels = {
    length: {
        meter: 'Meter (m)',
        kilometer: 'Kilometer (km)',
        centimeter: 'Centimeter (cm)',
        millimeter: 'Millimeter (mm)',
        mile: 'Mile (mi)',
        yard: 'Yard (yd)',
        foot: 'Foot (ft)',
        inch: 'Inch (in)'
    },
    weight: {
        kilogram: 'Kilogram (kg)',
        gram: 'Gram (g)',
        milligram: 'Milligram (mg)',
        pound: 'Pound (lb)',
        ounce: 'Ounce (oz)',
        ton: 'Ton (t)'
    },
    temperature: {
        celsius: 'Celsius (°C)',
        fahrenheit: 'Fahrenheit (°F)',
        kelvin: 'Kelvin (K)'
    },
    volume: {
        liter: 'Liter (L)',
        milliliter: 'Milliliter (mL)',
        gallon: 'Gallon (gal)',
        quart: 'Quart (qt)',
        pint: 'Pint (pt)',
        cup: 'Cup',
        fluid_ounce: 'Fluid Ounce (fl oz)'
    },
    area: {
        square_meter: 'Square Meter (m²)',
        square_kilometer: 'Square Kilometer (km²)',
        square_mile: 'Square Mile (mi²)',
        square_yard: 'Square Yard (yd²)',
        square_foot: 'Square Foot (ft²)',
        square_inch: 'Square Inch (in²)',
        hectare: 'Hectare (ha)',
        acre: 'Acre'
    },
    speed: {
        meter_per_second: 'Meter/Second (m/s)',
        kilometer_per_hour: 'Kilometer/Hour (km/h)',
        mile_per_hour: 'Mile/Hour (mph)',
        knot: 'Knot (kn)',
        foot_per_second: 'Foot/Second (ft/s)'
    },
    time: {
        second: 'Second (s)',
        minute: 'Minute (min)',
        hour: 'Hour (h)',
        day: 'Day (d)',
        week: 'Week (wk)',
        month: 'Month (mo)',
        year: 'Year (yr)'
    },
    data: {
        byte: 'Byte (B)',
        kilobyte: 'Kilobyte (KB)',
        megabyte: 'Megabyte (MB)',
        gigabyte: 'Gigabyte (GB)',
        terabyte: 'Terabyte (TB)',
        bit: 'Bit (b)',
        kilobyte_binary: 'Kibibyte (KiB)',
        megabyte_binary: 'Mebibyte (MiB)',
        gigabyte_binary: 'Gibibyte (GiB)'
    },
    currency: {
        usd: 'US Dollar (USD)',
        eur: 'Euro (EUR)',
        gbp: 'British Pound (GBP)',
        jpy: 'Japanese Yen (JPY)',
        cad: 'Canadian Dollar (CAD)',
        aud: 'Australian Dollar (AUD)',
        chf: 'Swiss Franc (CHF)',
        cny: 'Chinese Yuan (CNY)',
        inr: 'Indian Rupee (INR)',
        php: 'Philippine Peso (PHP)',
        krw: 'South Korean Won (KRW)',
        sgd: 'Singapore Dollar (SGD)',
        myr: 'Malaysian Ringgit (MYR)',
        thb: 'Thai Baht (THB)',
        vnd: 'Vietnamese Dong (VND)',
        idr: 'Indonesian Rupiah (IDR)',
        btc: 'Bitcoin (BTC)'
    }
};

function convertTemperature(value, from, to) {
    let celsius;
    switch (from) {
        case 'celsius': celsius = value; break;
        case 'fahrenheit': celsius = (value - 32) * 5 / 9; break;
        case 'kelvin': celsius = value - 273.15; break;
        default: return 0;
    }

    switch (to) {
        case 'celsius': return celsius;
        case 'fahrenheit': return (celsius * 9 / 5) + 32;
        case 'kelvin': return celsius + 273.15;
        default: return 0;
    }
}

function convertUnit(value, from, to, category) {
    if (category === 'temperature') {
        return convertTemperature(value, from, to);
    }

    const rates = conversionRates[category];
    if (!rates || !rates[from] || !rates[to]) return 0;

    const baseValue = value / rates[from];
    return baseValue * rates[to];
}

function formatResult(value) {
    if (Math.abs(value) >= 1e12 || (Math.abs(value) < 1e-10 && value !== 0)) {
        return value.toExponential(4);
    }
    if (Number.isInteger(value)) {
        return value.toLocaleString();
    }
    return value.toLocaleString(undefined, {
        minimumSignificantDigits: 1,
        maximumSignificantDigits: 10
    });
}

// ===== CONVERTER UI CONTROLS =====
let currentCategory = 'length';

function initConverter() {
    if (document.getElementById('categorySelect')) {
        loadConverter();
    }
    if (document.getElementById('userDisplay')) {
        checkSession();
    }
}

function loadConverter(category) {
    if (category) {
        currentCategory = category;
    }

    const categorySelect = document.getElementById('categorySelect');
    const fromUnit = document.getElementById('fromUnit');
    const toUnit = document.getElementById('toUnit');

    if (categorySelect) {
        currentCategory = categorySelect.value;
    }

    const units = conversionRates[currentCategory];
    const labels = unitLabels[currentCategory];

    if (fromUnit && toUnit && units && labels) {
        const unitKeys = Object.keys(units);
        fromUnit.innerHTML = '';
        toUnit.innerHTML = '';

        unitKeys.forEach(key => {
            const option1 = document.createElement('option');
            option1.value = key;
            option1.textContent = labels[key] || key;
            fromUnit.appendChild(option1);

            const option2 = document.createElement('option');
            option2.value = key;
            option2.textContent = labels[key] || key;
            toUnit.appendChild(option2);
        });

        if (unitKeys.length > 1) {
            toUnit.value = unitKeys[1];
        }
    }

    performConversion();
}

function performConversion() {
    const inputValue = document.getElementById('inputValue');
    const fromUnit = document.getElementById('fromUnit');
    const toUnit = document.getElementById('toUnit');
    const resultValue = document.getElementById('resultValue');
    const resultLabel = document.getElementById('resultLabel');

    if (!inputValue || !fromUnit || !toUnit || !resultValue || !resultLabel) return;

    const value = parseFloat(inputValue.value);
    if (isNaN(value)) {
        resultValue.textContent = '0';
        resultLabel.textContent = 'Enter a value to convert';
        return;
    }

    const from = fromUnit.value;
    const to = toUnit.value;

    const result = convertUnit(value, from, to, currentCategory);
    const formattedResult = formatResult(result);

    resultValue.textContent = formattedResult;

    const labels = unitLabels[currentCategory];
    const toLabel = labels && labels[to] ? labels[to] : to;
    resultLabel.textContent = toLabel;

    // Auto-save to history
    if (currentUser && value !== 0) {
        saveConversion(currentCategory, from, to, value, result);
    }
}

function swapUnits() {
    const fromUnit = document.getElementById('fromUnit');
    const toUnit = document.getElementById('toUnit');

    if (fromUnit && toUnit) {
        const temp = fromUnit.value;
        fromUnit.value = toUnit.value;
        toUnit.value = temp;
        performConversion();
    }
}

function updateUserDisplay() {
    const userDisplay = document.getElementById('userDisplay');
    const user = currentUser;

    if (userDisplay) {
        if (user) {
            userDisplay.innerHTML = `
                <span class="user-info">
                    👤 ${user.fullname}
                    <button onclick="handleLogout()" class="btn btn-danger btn-small">Logout</button>
                </span>
            `;
        } else {
            userDisplay.innerHTML = `
                <a href="login.php" class="btn btn-primary btn-small">Login</a>
                <a href="register.php" class="btn btn-secondary btn-small">Register</a>
            `;
        }
    }
}

// ===== AI UNIT & UNIT ALIASES =====
const unitAliases = {
    // Length
    meter: ['meter', 'meters', 'm'],
    kilometer: ['kilometer', 'kilometers', 'km', 'kms'],
    centimeter: ['centimeter', 'centimeters', 'cm', 'cms'],
    millimeter: ['millimeter', 'millimeters', 'mm', 'mms'],
    mile: ['mile', 'miles', 'mi'],
    yard: ['yard', 'yards', 'yd', 'yds'],
    foot: ['foot', 'feet', 'ft'],
    inch: ['inch', 'inches', 'in'],
    // Weight
    kilogram: ['kilogram', 'kilograms', 'kg', 'kgs'],
    gram: ['gram', 'grams', 'g'],
    milligram: ['milligram', 'milligrams', 'mg'],
    pound: ['pound', 'pounds', 'lb', 'lbs'],
    ounce: ['ounce', 'ounces', 'oz'],
    ton: ['ton', 'tons', 't'],
    // Temperature
    celsius: ['celsius', 'c', 'centigrade'],
    fahrenheit: ['fahrenheit', 'f'],
    kelvin: ['kelvin', 'k'],
    // Volume
    liter: ['liter', 'liters', 'litre', 'litres', 'l'],
    milliliter: ['milliliter', 'milliliters', 'ml', 'mls'],
    gallon: ['gallon', 'gallons', 'gal'],
    quart: ['quart', 'quarts', 'qt'],
    pint: ['pint', 'pints', 'pt'],
    cup: ['cup', 'cups'],
    fluid_ounce: ['fluid ounce', 'fluid ounces', 'fl oz', 'floz'],
    // Currency
    usd: ['dollar', 'dollars', 'usd', 'us dollar', 'us dollars'],
    eur: ['euro', 'euros', 'eur'],
    gbp: ['pound sterling', 'gbp', 'british pound'],
    jpy: ['yen', 'jpy', 'japanese yen'],
    php: ['peso', 'php', 'philippine peso', 'pesos'],
    sgd: ['sgd', 'singapore dollar'],
    btc: ['bitcoin', 'btc'],
    // Area
    square_meter: ['square meter', 'square meters', 'sq m', 'sqm'],
    // Speed
    kilometer_per_hour: ['km/h', 'kph', 'kmh', 'kilometer per hour'],
    mile_per_hour: ['mph', 'mile per hour'],
    // Data
    megabyte: ['megabyte', 'megabytes', 'mb'], 
    gigabyte: ['gigabyte', 'gigabytes', 'gb'],
    terabyte: ['terabyte', 'terabytes', 'tb'],
};

function normalizeUnit(input) {
    input = input.toLowerCase().trim();
    for (const [key, aliases] of Object.entries(unitAliases)) {
        for (const alias of aliases) {
            if (input === alias) return key;
        }
    }
    return input.replace(/s$/, '').replace(/[^a-z]/g, '');
}

function findCategoryByUnit(unitKey) {
    // Check which category this unit belongs to
    for (const [cat, units] of Object.entries(conversionRates)) {
        if (units[unitKey] !== undefined) return cat;
    }
    // Try normalized version
    const normalized = normalizeUnit(unitKey);
    for (const [cat, units] of Object.entries(conversionRates)) {
        if (units[normalized] !== undefined) return cat;
    }
    return null;
}

function parseAISmartInput(text) {
    text = text.toLowerCase().trim();
    
    // 1. Percentage calculation: "what is X% of Y?"
    const percentMatch = text.match(/what\s+is\s+(\d+(?:\.\d+)?)\s*%\s*of\s+(\d+(?:\.\d+)?)/);
    if (percentMatch) {
        const pct = parseFloat(percentMatch[1]);
        const num = parseFloat(percentMatch[2]);
        const result = (pct / 100) * num;
        return {
            type: 'calculation',
            display: `${pct}% of ${num}`,
            result: result,
            detail: `${num} × ${pct}% = ${result.toLocaleString()}`
        };
    }
    
    // 2. Simple percentage: "15% of 2000"
    const simplePct = text.match(/^(\d+(?:\.\d+)?)%\s+of\s+(\d+(?:\.\d+)?)/);
    if (simplePct) {
        const pct = parseFloat(simplePct[1]);
        const num = parseFloat(simplePct[2]);
        const result = (pct / 100) * num;
        return {
            type: 'calculation',
            display: `${pct}% of ${num}`,
            result: result,
            detail: `${num} × ${pct}% = ${result.toLocaleString()}`
        };
    }
    
    // 3. Temperature: "36.5 c to f" or "100 fahrenheit to celsius"
    const tempMatch = text.match(/([\d,.]+)\s*(c|celsius|f|fahrenheit|k|kelvin)\s*(?:to|in|as)\s*(c|celsius|f|fahrenheit|k|kelvin)/i);
    if (tempMatch) {
        const value = parseFloat(tempMatch[1].replace(/,/g, ''));
        const fromRaw = tempMatch[2].toLowerCase();
        const toRaw = tempMatch[3].toLowerCase();
        const from = normalizeUnit(fromRaw);
        const to = normalizeUnit(toRaw);
        if (from && to && from !== to) {
            const result = convertTemperature(value, from, to);
            return {
                type: 'conversion',
                category: 'temperature',
                from: from,
                to: to,
                value: value,
                result: result,
                display: `${value}° ${from} → ${formatResult(result)}° ${to}`
            };
        }
    }
    
    // 4. Currency conversion: "100 dollars to peso" or "50 usd to php"
    const currencyPatterns = [
        /(\d+(?:\.\d+)?)\s*(dollars?|usd|euros?|eur|pesos?|php|yen|jpy|gbp|sgd|btc|bitcoin)s?\s*(?:to|in|as)\s*(\w+)/i,
        /(\d+(?:\.\d+)?)\s*(php|usd|eur|gbp|jpy|sgd|btc)\s*(?:to|in|as)\s*(\w+)/i
    ];
    for (const pattern of currencyPatterns) {
        const match = text.match(pattern);
        if (match) {
            const value = parseFloat(match[1]);
            const fromRaw = match[2].toLowerCase();
            const toRaw = match[3].toLowerCase();
            const from = normalizeUnit(fromRaw);
            const to = normalizeUnit(toRaw);
            if (from && to && conversionRates.currency[from] && conversionRates.currency[to]) {
                const result = convertUnit(value, from, to, 'currency');
                return {
                    type: 'conversion',
                    category: 'currency',
                    from: from,
                    to: to,
                    value: value,
                    result: result,
                    display: `${value} ${from.toUpperCase()} → ${formatResult(result)} ${to.toUpperCase()}`
                };
            }
        }
    }
    
    // 5. General conversion: "X [unit] to [unit]"
    const genMatch = text.match(/([\d,.]+)\s*([a-z\s]+?)\s*(?:to|in|as)\s*([a-z\s]+?)$/i);
    if (genMatch) {
        const value = parseFloat(genMatch[1].replace(/,/g, ''));
        const fromRaw = genMatch[2].toLowerCase().trim();
        const toRaw = genMatch[3].toLowerCase().trim().replace(/[?.!]$/, '');
        
        // Normalize both units
        let from = normalizeUnit(fromRaw);
        let to = normalizeUnit(toRaw);
        
        // Find category
        let category = findCategoryByUnit(from);
        if (!category) category = findCategoryByUnit(to);
        
        if (category && conversionRates[category][from] !== undefined && conversionRates[category][to] !== undefined) {
            const result = convertUnit(value, from, to, category);
            const labels = unitLabels[category];
            const fromLabel = labels && labels[from] ? labels[from] : from;
            const toLabel = labels && labels[to] ? labels[to] : to;
            return {
                type: 'conversion',
                category: category,
                from: from,
                to: to,
                value: value,
                result: result,
                display: `${value} ${fromLabel} → ${formatResult(result)} ${toLabel}`
            };
        }
    }
    
    // 6. "convert X [unit] to [unit]" pattern
    const convertPattern = /convert\s+([\d,.]+)\s*([a-z\s]+?)\s*(?:to|in|as|into)\s*([a-z\s]+?)$/i;
    const convMatch = text.match(convertPattern);
    if (convMatch) {
        const value = parseFloat(convMatch[1].replace(/,/g, ''));
        const fromRaw = convMatch[2].toLowerCase().trim();
        const toRaw = convMatch[3].toLowerCase().trim().replace(/[?.!]$/, '');
        let from = normalizeUnit(fromRaw);
        let to = normalizeUnit(toRaw);
        let category = findCategoryByUnit(from);
        if (!category) category = findCategoryByUnit(to);
        if (category && conversionRates[category][from] !== undefined && conversionRates[category][to] !== undefined) {
            const result = convertUnit(value, from, to, category);
            const labels = unitLabels[category];
            const fromLabel = labels && labels[from] ? labels[from] : from;
            const toLabel = labels && labels[to] ? labels[to] : to;
            return {
                type: 'conversion',
                category: category,
                from: from,
                to: to,
                value: value,
                result: result,
                display: `${value} ${fromLabel} → ${formatResult(result)} ${toLabel}`
            };
        }
    }

    return null;
}

// ===== AI SMART INPUT HANDLER =====
function handleAISmartInput() {
    const input = document.getElementById('aiSmartInput');
    const resultBox = document.getElementById('aiResult');
    if (!input || !resultBox) return;
    
    const text = input.value.trim();
    if (!text) return;
    
    const parsed = parseAISmartInput(text);
    
    if (parsed) {
        if (parsed.type === 'conversion') {
            // Update the converter UI
            const select = document.getElementById('categorySelect');
            if (select && parsed.category) select.value = parsed.category;
            loadConverter(parsed.category);
            
            // Set values
            setTimeout(() => {
                const fromUnit = document.getElementById('fromUnit');
                const toUnit = document.getElementById('toUnit');
                const inputValue = document.getElementById('inputValue');
                if (fromUnit && toUnit && inputValue) {
                    if (fromUnit.querySelector(`option[value="${parsed.from}"]`)) fromUnit.value = parsed.from;
                    if (toUnit.querySelector(`option[value="${parsed.to}"]`)) toUnit.value = parsed.to;
                    inputValue.value = parsed.value;
                    performConversion();
                }
            }, 100);
            
            resultBox.style.display = 'block';
            resultBox.innerHTML = `
                <div class="ai-result-main">${parsed.display}</div>
                <div class="ai-result-detail">Auto-detected: <strong>${parsed.category}</strong> conversion</div>
            `;
        } else if (parsed.type === 'calculation') {
            resultBox.style.display = 'block';
            resultBox.innerHTML = `
                <div class="ai-result-main">${parsed.display} = ${formatResult(parsed.result)}</div>
                <div class="ai-result-detail">${parsed.detail}</div>
            `;
        }
    } else {
        resultBox.style.display = 'block';
        resultBox.innerHTML = `
            <div class="ai-result-error">❌ Could not understand "${text}"</div>
            <div class="ai-result-detail">Try: "100 dollars to peso", "36.5 c to f", "What is 15% of 2000?", or "5 meters to feet"</div>
        `;
    }
}

// ===== VOICE INPUT =====
let voiceRecognition = null;
let isRecording = false;

function startVoiceInput() {
    const voiceBtn = document.getElementById('voiceBtn');
    if (!voiceBtn) return;
    
    // Check for browser support
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        alert('Voice input is not supported in your browser. Try Chrome or Edge.');
        return;
    }
    
    if (isRecording) {
        // Stop recording
        if (voiceRecognition) voiceRecognition.stop();
        voiceBtn.classList.remove('voice-recording');
        voiceBtn.textContent = '🎤';
        isRecording = false;
        return;
    }
    
    voiceRecognition = new SpeechRecognition();
    voiceRecognition.lang = 'en-US';
    voiceRecognition.interimResults = false;
    voiceRecognition.maxAlternatives = 1;
    
    voiceBtn.classList.add('voice-recording');
    voiceBtn.textContent = '⏹️';
    isRecording = true;
    
    voiceRecognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        const input = document.getElementById('aiSmartInput');
        if (input) {
            input.value = transcript;
            handleAISmartInput();
        }
        voiceBtn.classList.remove('voice-recording');
        voiceBtn.textContent = '🎤';
        isRecording = false;
    };
    
    voiceRecognition.onerror = function() {
        voiceBtn.classList.remove('voice-recording');
        voiceBtn.textContent = '🎤';
        isRecording = false;
        const resultBox = document.getElementById('aiResult');
        if (resultBox) {
            resultBox.style.display = 'block';
            resultBox.innerHTML = '<div class="ai-result-error">❌ Voice recognition failed. Please try again.</div>';
        }
    };
    
    voiceRecognition.onend = function() {
        voiceBtn.classList.remove('voice-recording');
        voiceBtn.textContent = '🎤';
        isRecording = false;
    };
    
    voiceRecognition.start();
}

// ===== SMART SUGGESTIONS =====
const suggestionPresets = [
    { text: 'Convert 1 meter to feet', input: '1 meter to feet' },
    { text: '100 USD to PHP', input: '100 dollars to peso' },
    { text: '36.5°C to °F', input: '36.5 celsius to fahrenheit' },
    { text: '5 km to miles', input: '5 kilometers to miles' },
    { text: '1 kg to pounds', input: '1 kilogram to pounds' },
    { text: 'What is 15% of 2000?', input: 'What is 15% of 2000?' },
    { text: '1 gallon to liters', input: '1 gallon to liters' },
    { text: '10 EUR to USD', input: '10 euros to dollars' },
];

function loadSuggestions() {
    const list = document.getElementById('suggestionsList');
    if (!list) return;
    
    // Get last 3 from history for personalized suggestions, or use presets
    const container = document.getElementById('historyList');
    let chips = [...suggestionPresets];
    
    // Shuffle and pick 6
    chips = chips.sort(() => Math.random() - 0.5).slice(0, 6);
    
    list.innerHTML = chips.map(s => 
        `<button class="suggestion-chip" onclick="applySuggestion('${s.input.replace(/'/g, "\\'")}')">${s.text}</button>`
    ).join('');
}

function applySuggestion(text) {
    const input = document.getElementById('aiSmartInput');
    if (input) {
        input.value = text;
        handleAISmartInput();
    }
}

// ===== HISTORY EXPORT =====
async function exportHistory(format) {
    try {
        const response = await fetch(`${API_BASE}/save_history.php`);
        const data = await response.json();
        
        if (!data.success || !data.history || data.history.length === 0) {
            alert('No history to export.');
            return;
        }
        
        const rows = data.history.map((h, i) => [
            i + 1,
            h.category,
            h.input_value,
            h.from_unit,
            h.result_value,
            h.to_unit,
            new Date(h.created_at).toLocaleString()
        ]);
        
        if (format === 'csv') {
            let csv = 'No.,Category,Input Value,From,Result,To,Date\n';
            rows.forEach(r => { csv += r.join(',') + '\n'; });
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'ConvertPro_History_' + new Date().toISOString().slice(0,10) + '.csv';
            a.click();
            URL.revokeObjectURL(url);
        } else if (format === 'pdf') {
            if (typeof window.jspdf === 'undefined') {
                alert('PDF library still loading. Try again.');
                return;
            }
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape', 'mm', 'a4');
            doc.setFontSize(18);
            doc.setTextColor(102, 126, 234);
            doc.text('ConvertPro - Conversion History', 14, 20);
            doc.setFontSize(10);
            doc.setTextColor(100, 116, 139);
            doc.text('Generated: ' + new Date().toLocaleString(), 14, 28);
            
            doc.autoTable({
                startY: 35,
                head: [['#', 'Category', 'Value', 'From', 'Result', 'To', 'Date']],
                body: rows,
                theme: 'grid',
                headStyles: { fillColor: [102, 126, 234], textColor: 255, fontStyle: 'bold', fontSize: 9 },
                bodyStyles: { fontSize: 8 },
                alternateRowStyles: { fillColor: [248, 250, 252] }
            });
            
            doc.save('ConvertPro_History_' + new Date().toISOString().slice(0,10) + '.pdf');
        }
    } catch (e) {
        console.error('Export failed:', e);
        alert('Failed to export history.');
    }
}

// ===== INITIALIZE ON PAGE LOAD =====
document.addEventListener('DOMContentLoaded', initConverter);
