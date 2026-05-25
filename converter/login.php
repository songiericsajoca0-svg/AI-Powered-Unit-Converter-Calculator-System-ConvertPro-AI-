<?php require_once 'php/icons.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — ConvertPro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container fade-in">
        <div class="auth-image-side">
            <img src="https://images.unsplash.com/photo-1633265486064-086b219458ec?w=600&h=600&fit=crop&q=80" alt="">
            <div class="auth-image-overlay">
                <div class="overlay-icon"><?php echo icon_refresh(); ?></div>
                <h3>Welcome Back</h3>
                <p>Access your dashboard and continue converting units with precision and speed.</p>
            </div>
        </div>
        <div class="auth-form-side">
<a href="/converter/converter/index.php" class="back-link"><?php echo icon_arrow_left(); ?> Back to Home</a>            <div class="auth-header">
                <div class="auth-icon-box"><?php echo icon_lock(); ?></div>
                <h2>Sign In</h2>
                <p>Enter your credentials to continue</p>
            </div>
            <div id="loginAlert" class="alert"></div>
            <form onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="you@company.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password', this)"><?php echo icon_eye(); ?></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><?php echo icon_arrow_right(); ?> Sign In</button>
            </form>
            <div class="form-footer">Don't have an account? <a href="register.php">Create free account</a></div>
        </div>
    </div>
    <script src="js/script.js"></script>
    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<?php echo icon_eye_off(); ?>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<?php echo icon_eye(); ?>';
            }
        }
    </script>
</body>
</html>