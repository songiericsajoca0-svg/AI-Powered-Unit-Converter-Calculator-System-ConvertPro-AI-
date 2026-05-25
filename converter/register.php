<?php require_once 'php/icons.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — ConvertPro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container fade-in">
        <div class="auth-image-side">
            <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=600&h=600&fit=crop&q=80" alt="">
            <div class="auth-image-overlay">
                <div class="overlay-icon"><?php echo icon_trending_up(); ?></div>
                <h3>Get Started Free</h3>
                <p>Join thousands of professionals who trust ConvertPro for accurate unit conversions.</p>
            </div>
        </div>
        <div class="auth-form-side">
            <a href="index.php" class="back-link"><?php echo icon_arrow_left(); ?> Back to Home</a>
            <div class="auth-header">
                <div class="auth-icon-box"><?php echo icon_user(); ?></div>
                <h2>Create Account</h2>
                <p>Fill in the details to get started</p>
            </div>
            <div id="registerAlert" class="alert"></div>
            <form onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" placeholder="Juan Dela Cruz" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="you@company.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="Create a strong password" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password', this)"><?php echo icon_eye(); ?></button>
                    </div>
                    <div class="password-hint">Minimum 6 characters</div>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm_password" placeholder="Repeat your password" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('confirm_password', this)"><?php echo icon_eye(); ?></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-block"><?php echo icon_check_circle(); ?> Create Free Account</button>
            </form>
            <div class="form-footer">Already have an account? <a href="login.php">Sign in</a></div>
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