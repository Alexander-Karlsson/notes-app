<?php require __DIR__ . '/layout/header.php'?>

    <!-- <img class="svg" src="assets/undraw_love-note_c4fs.svg" alt="" width="80px"> -->
    <p class="logo">NeatNote<span>.</span></p>
        
    <div class="card">
        <form class="login-form" action="" method="POST">
            <label for="username">Användarnamn</label>
            <input type="text" name="username">
    
            <label for="password">Lösenord</label>
            <input type="password" name="password">
    
            <button class="btn-primary" type="submit">Logga in</button>
            <p class="divider">eller</p>
            <a class="btn-link" href="register.php">Registrera konto</a>
        </form>
    </div>

    <?php if(!empty($errors)): ?>
    <ul class="error-list">
        <?php foreach($errors as $error):?>
            <li><?= htmlspecialchars($error)?></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>