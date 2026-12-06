<?php
declare(strict_types=1);

session_start();
$config = require __DIR__ . '/config.php';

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
        $result['errors'][] = 'Je sessie is verlopen. Laad de pagina opnieuw en probeer nog eens.';
        return $result;
    }

    $lines = [];
    foreach ($fields as $name => $def) {
        $value = trim((string) ($_POST[$name] ?? ''));
        $value = str_replace(["\r", "\0"], '', $value);
        $result['old'][$name] = $value;

        if (($def['required'] ?? false) && $value === '') {
            $result['errors'][] = $def['label'] . ' is verplicht.';
            continue;
        }
        if ($value !== '' && ($def['type'] ?? '') === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $result['errors'][] = 'Vul een geldig e-mailadres in.';
        }
        if ($value !== '' && isset($def['options']) && !in_array($value, $def['options'], true)) {
            $result['errors'][] = 'Kies een geldige optie bij ' . strtolower($def['label']) . '.';
        }
        if (mb_strlen($value) > 5000) {
            $result['errors'][] = $def['label'] . ' is te lang.';
        }
        $lines[] = $def['label'] . ': ' . $value;
    }
    if ($result['errors']) {
        return $result;
    }

    $replyTo = $result['old']['email'] ?? '';
    $name    = $result['old']['naam'] ?? 'Onbekend';
    $subject = '=?UTF-8?B?' . base64_encode($subjectPrefix . ' van ' . $name) . '?=';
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
        $result['errors'][] = 'Je bericht kon niet verstuurd worden. Mail me rechtstreeks op ' . $config['email_to'] . '.';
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
    echo '<div class="hp" aria-hidden="true"><label for="website">Laat dit veld leeg</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>';
}
