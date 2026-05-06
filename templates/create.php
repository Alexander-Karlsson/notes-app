<?php require __DIR__ . "/layout/header.php" ?> 

    <div class="card create-note-card">
        <h2 class="card-title">Skapa ny anteckning</h2>
        <form action="" method="POST">
            <label for="title">Titel</label>
            <input type="text" name="title">

            <label for="text-content">Innehåll</label>
            <textarea class="text-content" name="text-content" id="text-content"></textarea>

            <button class="btn-primary" type="submit">Spara</button>
        </form>
    </div>

