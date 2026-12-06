<?php
// Receives the contact form and emails it to Ivo.
// Answers with JSON when the page sent it in the background, otherwise sends the visitor back to the page.

const TO = 'ivo@ivogretener.ch';
const FROM = 'ivo@ivogretener.ch'; // Infomaniak: must be an existing mailbox, same as "Sender Email" in the site's advanced settings

$wantsJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function finish(bool $ok, int $status = 200): void {
    global $wantsJson;
    http_response_code($ok ? 200 : $status);
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok]);
    } else {
        $back = $_SERVER['HTTP_REFERER'] ?? '/';
        if (parse_url($back, PHP_URL_HOST) !== $_SERVER['HTTP_HOST']) $back = '/';
        $back = strtok($back, '?#');
        header('Location: ' . $back . ($ok ? '?sent=1' : '') . '#kontakt', true, 303);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') finish(false, 405);

$clean = fn($v, $max) => mb_substr(trim(str_replace(["\r", "\n"], ' ', (string)($v ?? ''))), 0, $max);
$name    = $clean($_POST['name'] ?? '', 120);
$email   = $clean($_POST['email'] ?? '', 200);
$message = mb_substr(trim((string)($_POST['message'] ?? '')), 0, 5000);
$lang    = in_array($_POST['lang'] ?? '', ['de', 'en', 'fr'], true) ? $_POST['lang'] : 'de';

// Spam robots: they fill the hidden field, or send faster than a person can type.
$started = (int)($_POST['t'] ?? 0);
if (!empty($_POST['website']) || ($started && (time() * 1000 - $started) < 3000)) finish(true);

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) finish(false, 400);

$subject = 'Anfrage über ivogretener.ch – ' . $name;
$body = "Name: $name\nE-Mail: $email\nSprache: $lang\n\n$message\n\n--\nGesendet über das Kontaktformular auf ivogretener.ch";
$headers = implode("\r\n", [
    'From: Ivo Gretener Website <' . FROM . '>',
    'Reply-To: ' . mb_encode_mimeheader($name, 'UTF-8') . ' <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'MIME-Version: 1.0',
]);

$sent = mail(TO, mb_encode_mimeheader($subject, 'UTF-8'), $body, $headers, '-f' . FROM);
finish($sent, 500);
