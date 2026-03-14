<div class="card">
    <h1>TokenPay</h1>
    <p style="color: var(--text-muted); margin-bottom: 1rem;">Kirjaudu tilillesi tunnuksella (1–1000).</p>
    <?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="?page=login">
        <input type="hidden" name="action" value="login">
        <input type="number" name="user_id" min="1" max="1000" placeholder="Tili-ID (1–1000)" required autofocus>
        <button type="submit" class="btn btn-primary">Siirry tiliin</button>
    </form>
</div>
