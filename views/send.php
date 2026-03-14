<?php /** @var array $user */ ?>
<div class="card">
    <h1>Lähetä tokeneita</h1>
    <p style="color: var(--text-muted); margin-bottom: 1rem;">Skannaa vastaanottajan QR-koodi kameralla.</p>
    <div id="scanner-container">
        <div id="reader"></div>
    </div>
    <div id="transfer-panel" style="display: none;">
        <p class="balance" id="send-amount">0 tokenia</p>
        <p style="color: var(--text-muted); margin-bottom: 0.75rem;">Vastaanottaja: tili #<span id="send-to-id">-</span></p>
        <form method="post" action="?page=send">
            <input type="hidden" name="action" value="transfer">
            <input type="hidden" name="qr_payload" id="qr-payload" value="">
            <button type="submit" class="btn btn-primary">Lähetä tokenit</button>
        </form>
    </div>
</div>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function() {
    const transferPanel = document.getElementById('transfer-panel');
    const sendAmount = document.getElementById('send-amount');
    const sendToId = document.getElementById('send-to-id');
    const qrPayload = document.getElementById('qr-payload');
    const readerDiv = document.getElementById('reader');
    let scanner = null;
    let scanHandled = false;

    function onScanSuccess(decodedText) {
        const match = decodedText.match(/^TOKENPAY:request:(\d+):(\d+)$/);
        if (!match) return;
        if (scanHandled) return;
        scanHandled = true;

        var container = document.getElementById('scanner-container');
        if (container) container.style.display = 'none';

        if (navigator.vibrate) {
            try { navigator.vibrate(200); } catch (e) {}
        }

        const toId = match[1];
        const amount = match[2];
        sendAmount.textContent = amount + ' tokenia';
        sendToId.textContent = toId;
        qrPayload.value = decodedText;
        transferPanel.style.display = 'block';

        if (scanner && typeof scanner.isScanning === 'function' && scanner.isScanning()) {
            scanner.stop().catch(function() {});
        }
    }

    function startScanner() {
        if (scanner) return;
        scanner = new Html5Qrcode('reader');
        scanner.start(
            { facingMode: 'environment' },
            { fps: 10 },
            onScanSuccess,
            function() {}
        ).catch(function(err) {
            document.getElementById('scanner-container').innerHTML =
                '<p class="error">Kamera ei käytettävissä. Anna lupa kameran käytölle tai syötä QR-data manuaalisesti.</p>' +
                '<input type="text" id="manual-qr" placeholder="TOKENPAY:request:tiliId:summa" style="margin-bottom: 0.5rem;">' +
                '<button type="button" class="btn btn-secondary" id="btn-manual">Käytä</button>';
            document.getElementById('btn-manual').onclick = function() {
                const v = document.getElementById('manual-qr').value.trim();
                if (v) onScanSuccess(v);
            };
        });
    }

    startScanner();
})();
</script>
