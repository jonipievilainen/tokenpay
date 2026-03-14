<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

session_start();

$store = new \TokenPay\UserStore();

$page = $_GET['page'] ?? 'login';
$action = $_POST['action'] ?? null;
$transferError = null;

// POST: kirjautuminen
if ($action === 'login') {
    $id = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
    if ($id >= 1 && $id <= 1000 && $store->userExists($id)) {
        $_SESSION['user_id'] = $id;
        header('Location: ?page=menu');
        exit;
    }
    $error = 'Syötä kelvollinen tunnus (1–1000).';
}

// POST: siirrä tokenit (lähetä tokeneita)
if ($action === 'transfer') {
    $userId = (int) ($_SESSION['user_id'] ?? 0);
    $payload = $_POST['qr_payload'] ?? '';
    if ($userId && $payload && preg_match('/^TOKENPAY:request:(\d+):(\d+)$/', $payload, $m)) {
        $toUserId = (int) $m[1];
        $amount = (int) $m[2];
        try {
            $result = $store->transfer($userId, $toUserId, $amount);
            if ($result['success']) {
                header('Location: ?page=menu&msg=siirto_ok');
                exit;
            }
            $transferError = $result['error'] ?? 'Siirto epäonnistui.';
        } catch (\Throwable $e) {
            $transferError = $e->getMessage();
        }
    } else {
        $transferError = 'Virheellinen QR-data.';
    }
}

$userId = (int) ($_SESSION['user_id'] ?? 0);
$user = $userId ? $store->getUserById($userId) : null;

// Uloskirjaus
if ($page === 'logout') {
    unset($_SESSION['user_id']);
    header('Location: ?page=login');
    exit;
}

// Suojatut sivut vaativat kirjautumisen
if (!in_array($page, ['login', 'qr-image'], true) && !$user) {
    header('Location: ?page=login');
    exit;
}

$message = $_GET['msg'] ?? null;
$transferError = $transferError ?? null;

// Reititys näkymiin
$viewFile = match ($page) {
    'login' => 'login',
    'menu' => 'menu',
    'request' => 'request',
    'send' => 'send',
    'history' => 'history',
    'qr-image' => null,
    default => 'login',
};

// QR data-URI Pyydä tokeneita -sivulla (sama pyyntö = kuva varmasti näkyy)
$qrDataUri = null;
if ($page === 'request' && $user) {
    $amount = isset($_GET['amount']) ? (int) $_GET['amount'] : 0;
    if ($amount > 0) {
        $payload = 'TOKENPAY:request:' . (int) $user['id'] . ':' . $amount;
        try {
            $qrResult = \TokenPay\QrGenerator::dataUri($payload);
            $qrDataUri = $qrResult;
        } catch (Throwable $e) {
            $qrDataUri = ''; // näytetään virhe näkymässä
        }
    }
}

if ($viewFile === null && $page === 'qr-image') {
    require __DIR__ . '/../views/qr-image.php';
    exit;
}

if ($viewFile) {
    require __DIR__ . '/../views/layout.php';
}
