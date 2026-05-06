<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <script>
        const theme = localStorage.getItem('theme') ?? 'light';
        document.documentElement.setAttribute('data-theme', theme);
        console.log("theme loaded", theme);
    </script>

    <link rel="stylesheet" href="/notes-app/css/style.css">
    <link rel="shortcut icon" href="assets/undraw_love-note_c4fs.svg" type="image/x-icon">
    
    
</head>
<body>
    <nav class="header-navigation">
        <a class="header-logo" href="/notes-app/controllers/homeController.php">NeatNote<span>.</span></a>
        <div class="header-btns">
            <button class="btn-theme" id="themeToggle" aria-label="Växla tema">
                <span class="btn-theme__icon"></span>
            </button>
            <a href="/notes-app/controllers/createController.php" class="btn-add-note">+</a>
            <a class="btn-logout" href="/notes-app/controllers/logoutController.php">Logga ut</a>
        </div>
    </nav>

    <script src="/notes-app/themeToggle.js"></script>
</body>
</html>