
<?php require __DIR__ . '/layout/header.php' ?>

<div class="page-content">
    <h1>Mina Anteckningar</h1>
        <?php if(!empty($notes)): ?>
        <ul class="user-notes-list">
            <?php foreach($notes as $note): ?>
                
                    <li class="note-card">
                        <div class="card-header">
                            <div class="card-info">
                                <div class="note-title">
                                    <?= htmlspecialchars($note['title']) ?>
                                </div>
                                <div class="note-created">
                                    <?= htmlspecialchars(date('y-m-d h:i A', strtotime($note['created_at']))) ?>
                                </div>
                            </div>
                            <div class="card-btns">
                                <a href="/notes-app/controllers/editController.php?id=<?= $note['id'] ?>"
                                    class="note-actions">
                                    Redigera
                                </a>
                                <a href="/notes-app/controllers/deleteController.php?id=<?= $note['id'] ?>" 
                                    class="note-actions btn-delete">
                                    Radera
                                </a>
                            </div>
                            
                                 
                        </div>
                        
                        <div class="note-content">
                            <?= htmlspecialchars($note['content']) ?>
                        </div>
                    </li>

                   
                
                <?php endforeach; ?>
        </ul>
        <?php endif; ?>
</div>

<script src="/notes-app/noteExpander.js"></script>
<script src="/notes-app/confirmDelete.js"></script> <!-- ful js lösning för bekräftning av borttagning -->
    

 



