<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy - FoodFusion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="brp/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">FoodFusion</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="recipes.php">Recipe Collection</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="resources.php">Culinary Resources</a></li>
                <li><a href="educational.php">Educational Resources</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="cookie-policy">
            <h1>Cookie Policy</h1>
            <div class="policy-content">
                <h2>What are cookies?</h2>
                <p>Cookies are small text files that are stored on your computer or mobile device when you visit our website. They help us improve your browsing experience and provide essential functionality.</p>

                <h2>How we use cookies</h2>
                <ul>
                    <li>Essential cookies: Required for basic website functionality</li>
                    <li>Preference cookies: Remember your settings and preferences</li>
                    <li>Analytics cookies: Help us understand how visitors use our site</li>
                    <li>Marketing cookies: Used to deliver relevant advertisements</li>
                </ul>

                <h2>Managing cookies</h2>
                <p>You can control and manage cookies in your browser settings. Please note that removing or blocking cookies may impact your website experience.</p>

                <button id="manageCookies" class="btn btn-primary">Manage Cookie Preferences</button>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 FoodFusion. All rights reserved.</p>
        <a href="privacy.php">Privacy Policy</a> | <a href="cookies.php">Cookie Policy</a>
        <div class="social-media">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook fa-2x"></i></a>
            <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter fa-2x"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram fa-2x"></i></a>
        </div>
    </footer>

    <script src="brp/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const manageCookiesBtn = document.getElementById("manageCookies");
            
            manageCookiesBtn.addEventListener("click", function() {
                // Clear existing cookies
                clearCookie("cookiesAccepted");
                // Redirect to home page to show cookie consent again
                window.location.href = "index.php";
            });

            function clearCookie(name) {
                document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            }
        });
    </script>
</body>
</html>