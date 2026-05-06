<?php require __DIR__ . '/layout/header.php' ?>
    
    <!-- <img class="svg" src="assets/undraw_love-note_c4fs.svg" alt="" width="80px"> -->
        <p class="logo">NeatNote<span>.</span></p>
    
    <div class="card">
        <h2 class="card-title">Registrera nytt konto</h2>
        <form action="" method="POST">
            
            <label for="username">Användarnamn</label>
            <input type="text" name="username" >

            <label for="email">Epostadress</label>
            <input type="email" name="email">

            <label for="password">Lösenord (Minst 8 tecken)</label>
            <input type="password" name="password" >

            <label for="confirm-password">Bekräfta lösenord</label>
            <input type="password" name="confirm-password">

            <button class="btn-primary" type="submit">Registrera</button>
        </form>
    </div>
    <?php if(!empty($errors)): ?>
        <ul class="error-list">
            <?php foreach($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
