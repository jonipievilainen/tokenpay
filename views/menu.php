<?php /** @var array $user */ ?>
<div class="card">
    <h2>Tili #<?= (int) $user['id'] ?></h2>
    <p class="balance"><?= (int) $user['amount'] ?> tokenia</p>
    <a href="?page=request" class="btn btn-primary btn-block">Pyydä tokeneita</a>
    <a href="?page=send" class="btn btn-primary btn-block">Lähetä tokeneita</a>
    <a href="?page=history" class="btn btn-secondary btn-block">Siirtohistoria</a>
    <a href="?page=logout" class="btn btn-secondary btn-block" style="margin-top: 1rem;">Kirjaudu ulos</a>
</div>
