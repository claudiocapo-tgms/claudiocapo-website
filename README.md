# Claudio Capo Website

Persoonlijke website in PHP, zonder framework of database. Vier pagina's: `index.php`, `over-mij.php`, `cursussen.php`, `contact.php`.

## Lokaal bekijken

```
cd "Claudio Capo Website"
php -S localhost:8000
```

Open daarna http://localhost:8000. Op een Mac installeer je PHP met `brew install php` als het nog niet aanwezig is.

## Eerst invullen

In `includes/config.php`:
- `email_to`: het adres waar berichten uit de formulieren binnenkomen
- `email_from`: een afzender op je eigen domein (bv. website@claudiocapo.be)
- `linkedin`: de link naar je profiel

In `cursussen.php`: de duur en het maximum aantal deelnemers van de cursus.

## Structuur

- `includes/bootstrap.php`: sessie, config, formulierverwerking (validatie, CSRF, honeypot, mail)
- `includes/header.php` en `footer.php`: menu en afsluiter, gedeeld door alle pagina's
- `assets/css/style.css`: alle stijlen, met de kleuren en maten uit het design system "Claudio Capo"
- `assets/img/claudio.jpg`: portretfoto

## Online zetten

Werkt op elke gewone PHP-hosting (PHP 8.0 of hoger). Upload de hele map naar de webroot en laat claudiocapo.be daarnaar wijzen in plaats van naar Gumroad.

De formulieren versturen met PHP `mail()`. Komen berichten niet aan of in spam, stel dan bij je host een e-mailadres op je domein in als `email_from`, of vervang `mail()` door SMTP (bv. via PHPMailer).
