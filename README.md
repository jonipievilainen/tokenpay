# TokenPay

Alipay-inspiroitu token-sovellus. PHP 8.4.

## Asennus

```bash
composer install
```

## Käynnistys

```bash
cd public
php -S localhost:8080
```

Avaa selaimessa: http://localhost:8080

## Käyttö

1. **Kirjautuminen** – Syötä tili-ID 1–1000 ja paina "Siirry tiliin".
2. **Valikko** – Valitse: Pyydä tokeneita, Lähetä tokeneita tai Siirtohistoria.
3. **Pyydä tokeneita** – Syötä summa, paina "Generoi QR-koodi". Näytä QR vastaanottajalle.
4. **Lähetä tokeneita** – Skannaa vastaanottajan QR-koodi (kamera tai manuaalinen syöte), tarkista summa ja paina "Lähetä tokenit".
5. **Siirtohistoria** – Vihreä = saapuvat, punainen = lähtevät siirrot.

Jokaisella tilillä on oletuksena 1000 tokenia. Tiedot tallennetaan **`data/users.json`** – tiedosto luodaan automaattisesti jos sitä ei ole. Jotta siirrot tallentuvat, varmista että web-palvelin voi kirjoittaa kansioon `data/` (esim. `chmod 775 data` tai `chown www-data data`).

## users.json – generointi

Tiedosto luodaan automaattisesti ensimmäisellä käynnistyskerralla, jos `data/users.json` puuttuu. Voit generoida sen myös komentoriviltä:

```bash
# Luo data/users.json (1000 käyttäjää, id 1–1000, saldo 1000, tyhjä historia)
php bin/generate-users.php
```

Jos tiedosto on jo olemassa, sitä ei ylikirjoiteta. Uusi tyhjä tiedosto (esim. testaus):

```bash
php bin/generate-users.php --reset
```

Rakenne: `{"users": {"1": {"id": 1, "amount": 1000, "transactionHistory": []}, ...}}`. Varmista että kansio `data/` on olemassa ja kirjoitettavissa.
