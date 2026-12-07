<?php
declare(strict_types=1);

session_start();
$config = require __DIR__ . '/config.php';

// Taal: de pagina zet $lang ('en' of 'nl') voor ze de bootstrap laadt. Standaard Engels.
$lang = (isset($lang) && $lang === 'nl') ? 'nl' : 'en';
$T = require __DIR__ . '/lang/' . $lang . '.php';

/** Zoekt een vertaling op via een sleutel als 'home.hero.title'. */
function t_raw(string $key): mixed
{
    global $T;
    $value = $T;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return '[' . $key . ']';
        }
        $value = $value[$part];
    }
    return $value;
}
/** Vertaling als veilige tekst (HTML-escaped). */
function t(string $key): string { return e((string) t_raw($key)); }
/** Vertaling als platte tekst (voor gebruik met e() of in mails). */
function tp(string $key): string { return (string) t_raw($key); }
/** Vertaling die zelf vertrouwde HTML bevat (alleen eigen tekst, nooit gebruikersinvoer). */
function th(string $key): string { return (string) t_raw($key); }
/** Vertaling als lijst. */
function ta(string $key): array { $v = t_raw($key); return is_array($v) ? $v : []; }

/** Alle pagina's met hun adres per taal. Een pagina zonder 'en' bestaat alleen in het Nederlands. */
const ROUTES = [
    'home'    => ['en' => '/',            'nl' => '/nl/'],
    'about'   => ['en' => '/about.php',   'nl' => '/nl/over-mij.php'],
    'contact' => ['en' => '/contact.php', 'nl' => '/nl/contact.php'],
    'courses' => ['nl' => '/nl/cursussen.php'],
    'cookies' => ['en' => '/cookies.php', 'nl' => '/nl/cookies.php'],
    'legal'   => ['en' => '/legal.php',   'nl' => '/nl/juridische-info.php'],
    'privacy' => ['en' => '/privacy.php', 'nl' => '/nl/privacy.php'],
];
function route(string $page, string $lang): ?string
{
    return ROUTES[$page][$lang] ?? null;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Verwerkt een formulier: controleert, verstuurt per mail en geeft
 * ['sent' => bool, 'errors' => string[], 'old' => array] terug.
 *
 * @param array<string, array{label:string, required?:bool, type?:string, options?:string[]}> $fields
 */
function handle_form(array $fields, string $subjectPrefix, array $config): array
{
    $result = ['sent' => false, 'errors' => [], 'old' => []];
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return $result;
    }

    // Spam: verborgen veld moet leeg blijven, en het formulier mag niet sneller dan 3 seconden verstuurd worden.
    if (!empty($_POST['website']) || (time() - (int) ($_POST['ts'] ?? 0)) < 3) {
        $result['sent'] = true; // bots krijgen een neutrale bevestiging
        return $result;
    }
    if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        $result['errors'][] = tp('form.session');
        return $result;
    }

    $lines = [];
    foreach ($fields as $name => $def) {
        $value = trim((string) ($_POST[$name] ?? ''));
        $value = str_replace(["\r", "\0"], '', $value);
        $result['old'][$name] = $value;

        if (($def['required'] ?? false) && $value === '') {
            $result['errors'][] = str_replace('{label}', $def['label'], tp('form.required'));
            continue;
        }
        if ($value !== '' && ($def['type'] ?? '') === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $result['errors'][] = tp('form.email');
        }
        if ($value !== '' && isset($def['options']) && !in_array($value, $def['options'], true)) {
            $result['errors'][] = str_replace('{label}', mb_strtolower($def['label']), tp('form.option'));
        }
        if (mb_strlen($value) > 5000) {
            $result['errors'][] = str_replace('{label}', $def['label'], tp('form.toolong'));
        }
        $lines[] = $def['label'] . ': ' . $value;
    }
    if ($result['errors']) {
        return $result;
    }

    $replyTo = $result['old']['email'] ?? '';
    $name    = $result['old']['naam'] ?? tp('form.unknown');
    $subject = '=?UTF-8?B?' . base64_encode($subjectPrefix . tp('form.subject_from') . $name) . '?=';
    $headers = [
        'From: ' . $config['site_name'] . ' <' . $config['email_from'] . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];
    if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    $ok = @mail($config['email_to'], $subject, implode("\n", $lines), implode("\r\n", $headers));
    if ($ok) {
        $result['sent'] = true;
        $result['old'] = [];
    } else {
        $result['errors'][] = str_replace('{email}', $config['email_to'], tp('form.mailfail'));
    }
    return $result;
}

function render_notice(array $form, string $okText): void
{
    if ($form['sent']) {
        echo '<p class="notice notice-ok" role="status">' . e($okText) . '</p>';
    }
    if ($form['errors']) {
        echo '<div class="notice notice-error" role="alert">';
        foreach ($form['errors'] as $error) {
            echo '<p>' . e($error) . '</p>';
        }
        echo '</div>';
    }
}

function form_guard(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
    echo '<input type="hidden" name="ts" value="' . time() . '">';
    echo '<div class="hp" aria-hidden="true"><label for="website">' . t('form.honeypot') . '</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>';
}
