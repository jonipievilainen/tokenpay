<?php
/** @var array $user */
/** @var string|null $qrDataUri */
$amount = isset($_GET['amount']) ? (int) $_GET['amount'] : 0;
?>
<div class="card">
    <h1>Pyydä tokeneita</h1>
    <p style="color: var(--text-muted); margin-bottom: 1rem;">Syötä pyydettävä määrä. QR-koodissa on tili #<?= (int) $user['id'] ?> ja summa.</p>
    <form id="form-request" method="get" action="">
        <input type="hidden" name="page" value="request">
        <input type="number" id="amount" name="amount" min="1" placeholder="Tokeneiden määrä" value="<?= $amount > 0 ? $amount : '' ?>" required>
        <button type="submit" class="btn btn-primary">Generoi QR-koodi</button>
    </form>
    <?php if ($amount > 0): ?>
    <div class="qr-placeholder">
        <p style="margin-bottom: 0.5rem;"><strong><?= $amount ?> tokenia</strong> → Tili #<?= (int) $user['id'] ?></p>
        <?php if (!empty($qrDataUri)): ?>
        <img src="<?= htmlspecialchars($qrDataUri) ?>" alt="QR-koodi" width="260" height="260">
        <?php else: ?>
        <p class="error">QR-koodin generointi epäonnistui. Tarkista että composer install on ajettu (endroid/qr-code).</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
