<?php
require_once 'php/config.php';
require_once 'php/icons.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConvertPro — Unit Converter</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero {
            text-align: center;
            margin-bottom: 10px;
        }
        .hero .logo-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
        }
        .hero .logo-icon svg {
            width: 32px;
            height: 32px;
            color: white;
        }
        .hero h1 {
            font-size: 2.8rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
        }
        .hero p {
            font-size: 1.1rem;
            color: #666;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 35px 0;
        }
        .cta-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #eee;
        }
        .cta-section p {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .features-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container fade-in">
        <div class="card">
            <!-- Header / Hero -->
            <div class="hero">
                <div class="logo-icon"><?php echo icon_refresh(); ?></div>
                <h1>ConvertPro</h1>
                <p>Convert units instantly — Length, Weight, Temperature, Volume, Currency, and more. Fast, accurate, and easy to use.</p>
            </div>

            <!-- Features -->
            <div class="features-grid">
                <div class="feature-item">
                    <div class="fi-icon icon-bounce"><?php echo icon_ruler(); ?></div>
                    <h4>Length & Distance</h4>
                    <p>Meters, miles, inches, and more</p>
                </div>
                <div class="feature-item">
                    <div class="fi-icon icon-bounce" style="animation-delay:0.1s"><?php echo icon_weight(); ?></div>
                    <h4>Weight & Mass</h4>
                    <p>Kilograms, pounds, ounces</p>
                </div>
                <div class="feature-item">
                    <div class="fi-icon icon-bounce" style="animation-delay:0.2s"><?php echo icon_thermometer(); ?></div>
                    <h4>Temperature</h4>
                    <p>Celsius, Fahrenheit, Kelvin</p>
                </div>
                <div class="feature-item">
                    <div class="fi-icon icon-bounce" style="animation-delay:0.3s"><?php echo icon_droplet(); ?></div>
                    <h4>Volume</h4>
                    <p>Liters, gallons, cups</p>
                </div>
                <div class="feature-item">
                    <div class="fi-icon icon-bounce" style="animation-delay:0.4s"><?php echo icon_dollar(); ?></div>
                    <h4>Currency</h4>
                    <p>USD, EUR, PHP, BTC & more</p>
                </div>
                <div class="feature-item">
                    <div class="fi-icon icon-bounce" style="animation-delay:0.5s"><?php echo icon_grid(); ?></div>
                    <h4>More Categories</h4>
                    <p>Area, Speed, Time, Data</p>
                </div>
            </div>

            <!-- Calculator Section -->
            <div style="display:flex;justify-content:center;margin-bottom:35px;">
                <a href="calculator.php" style="text-decoration:none;width:100%;max-width:320px;">
                    <div class="feature-item" style="margin:0;">
                        <div class="fi-icon icon-pulse"><?php echo icon_zap(); ?></div>
                        <h4>Calculator</h4>
                        <p>Basic & Scientific calculator</p>
                    </div>
                </a>
            </div>

            <!-- CTA Buttons -->
            <div class="button-group">
                <a href="login.php" class="btn btn-primary"><?php echo icon_lock(); ?> Sign In</a>
                <a href="register.php" class="btn btn-secondary"><?php echo icon_user(); ?> Register</a>
            </div>

            <div class="cta-section">
                <p>Already have an account? <a href="login.php" style="color:#667eea;font-weight:600;text-decoration:none;">Sign in</a> &nbsp;|&nbsp; Don't have one? <a href="register.php" style="color:#667eea;font-weight:600;text-decoration:none;">Create account</a></p>
            </div>
        </div>
    </div>
</body>
</html>