#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Luo data/users.json jos sitä ei ole.
 * Rakenteessa 1000 käyttäjää (id 1–1000), jokaisella saldo 1000, tyhjä siirtohistoria.
 * Jos tiedosto on jo olemassa, sitä ei ylikirjoiteta.
 *
 * Käyttö:
 *   php bin/generate-users.php
 *
 * Uusi tyhjä tiedosto (ylikirjoita olemassa oleva):
 *   php bin/generate-users.php --reset
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

$dataFile = $baseDir . '/data/users.json';
$reset = in_array('--reset', $argv ?? [], true);

if ($reset && is_file($dataFile)) {
    unlink($dataFile);
    echo "Poistettu: {$dataFile}\n";
}

$store = new \TokenPay\UserStore();
$store->getAllUsers(); // varmistaa että load/save on ajettu

if (is_file($dataFile)) {
    echo "Käytössä: {$dataFile}\n";
} else {
    echo "Tiedostoa ei luotu. Tarkista kirjoitusoikeudet kansioon data/.\n";
    exit(1);
}

echo "Valmis. Käyttäjiä 1–1000, oletussaldo 1000 tokenia.\n";
