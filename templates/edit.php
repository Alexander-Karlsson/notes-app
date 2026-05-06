
<?php /** @var array $note */ ?> <!-- VSCode slutade aldrig klaga på att $note inte fanns. Frågade AI om lösning att bli av med varning -->

    <div class="card create-note-card">
        <h2 class="card-title">Redigera anteckning</h2>
        <form action="" method="POST">
            <label for="title">Titel</label>
            <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>">

            <label for="note-content">Innehåll</label>
            <textarea class="text-content" 
            name="note-content" 
            id="note-content"><?= htmlspecialchars($note['content']) ?>
            </textarea>

            <button class="btn-primary" type="submit">Spara</button>
        </form>
    </div>

