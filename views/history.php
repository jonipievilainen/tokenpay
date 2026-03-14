<?php
/** @var array $user */
$userId = (int) $user['id'];
$history = $user['transactionHistory'] ?? [];
// Uusimmat ensin
$history = array_reverse($history);
?>
<div class="card">
    <h1>Siirtohistoria</h1>
    <p style="color: var(--text-muted); margin-bottom: 1rem;">Tili #<?= $userId ?> – saldo: <?= (int) $user['amount'] ?> tokenia</p>
    <?php if (empty($history)): ?>
    <p style="color: var(--text-muted);">Ei siirtoja vielä.</p>
    <?php else: ?>
    <ul class="tx-list">
        <?php foreach ($history as $tx):
            $amount = (int) $tx['amount'];
            $fromId = (int) $tx['fromId'];
            $toId = (int) $tx['toId'];
            $isIncoming = ($toId === $userId);
            $cssClass = $isIncoming ? 'tx-in' : 'tx-out';
            $sign = $isIncoming ? '+' : '−';
            $desc = $isIncoming
                ? "Saatu tililtä #{$fromId}: {$sign}{$amount} tokenia"
                : "Lähetetty tilille #{$toId}: {$sign}{$amount} tokenia";
        ?>
        <li class="<?= $cssClass ?>"><?= htmlspecialchars($desc) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</div>
