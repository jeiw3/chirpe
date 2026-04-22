<h1>Usuarios</h1>

<?php foreach ($users as $user): ?>
    <p><?= $user['name'] ?> - <?= $user['email'] ?></p>
<?php endforeach; ?>