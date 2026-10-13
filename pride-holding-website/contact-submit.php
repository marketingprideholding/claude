<?php
/**
 * Enquiry form handler.
 * - AJAX requests (jQuery) get a JSON response.
 * - Regular form posts (JavaScript off) are redirected back to the homepage.
 * Every valid enquiry is emailed to CONTACT['form_to'] and appended to storage/enquiries.log.
 */

declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/functions.php';

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

function respond(bool $ok, string $message, array $errors, bool $isAjax, int $code = 200): void
{
    if ($isAjax) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => (object) $errors]);
    } else {
        header('Location: index.php?enquiry=' . ($ok ? 'sent' : 'error') . '#contact', true, 303);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(false, 'Method not allowed.', [], $isAjax, 405);
}

if (!csrf_valid($_POST['csrf'] ?? null)) {
    respond(false, 'Your session expired. Reload the page and try again.', [], $isAjax, 419);
}

// Honeypot: bots fill hidden fields. Pretend success so they don't retry.
if (!empty($_POST['website'])) {
    respond(true, 'Thank you. Your enquiry has been sent.', [], $isAjax);
}

// Basic rate limit: one enquiry per 30 seconds per session.
$now = time();
if (!empty($_SESSION['last_enquiry']) && $now - (int) $_SESSION['last_enquiry'] < 30) {
    respond(false, 'Please wait a few seconds before sending another enquiry.', [], $isAjax, 429);
}

$clean = static fn(string $key): string => trim(str_replace(["\r", "\0"], '', (string) ($_POST[$key] ?? '')));

$data = [
    'name'    => $clean('name'),
    'email'   => $clean('email'),
    'phone'   => $clean('phone'),
    'topic'   => $clean('topic'),
    'message' => trim((string) ($_POST['message'] ?? '')),
];

$errors = [];
if ($data['name'] === '' || mb_strlen($data['name']) > 120) {
    $errors['name'] = 'Enter your full name.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 160) {
    $errors['email'] = 'Enter an email address like name@company.com.';
}
if ($data['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,40}$/', $data['phone'])) {
    $errors['phone'] = 'Use digits, spaces, + or brackets only.';
}
if (!in_array($data['topic'], ENQUIRY_TYPES, true)) {
    $errors['topic'] = 'Choose an enquiry type.';
}
$msgLen = mb_strlen($data['message']);
if ($msgLen < 10 || $msgLen > 3000) {
    $errors['message'] = 'Write a short message (at least 10 characters) so we can route your enquiry.';
}

if ($errors) {
    respond(false, 'Please correct the highlighted fields.', $errors, $isAjax, 422);
}

// Strip newlines from anything that lands in a mail header.
$headerSafe = static fn(string $v): string => preg_replace('/[\r\n]+/', ' ', $v);

$subject = 'Website enquiry: ' . $headerSafe($data['topic']) . ' — ' . $headerSafe($data['name']);
$body = "New enquiry from the Pride Group website\n\n"
      . "Name:    {$data['name']}\n"
      . "Email:   {$data['email']}\n"
      . "Phone:   " . ($data['phone'] ?: '-') . "\n"
      . "Topic:   {$data['topic']}\n"
      . "Date:    " . gmdate('Y-m-d H:i') . " UTC\n\n"
      . "Message:\n{$data['message']}\n";

$headers = implode("\r\n", [
    'From: ' . SITE['name'] . ' Website <' . CONTACT['form_from'] . '>',
    'Reply-To: ' . $headerSafe($data['name']) . ' <' . $headerSafe($data['email']) . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
]);

$mailed = @mail(CONTACT['form_to'], '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);

// Keep a local copy so no enquiry is lost if mail delivery fails.
$logDir = __DIR__ . '/storage';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}
$logged = @file_put_contents(
    $logDir . '/enquiries.log',
    json_encode($data + ['mailed' => $mailed, 'at' => gmdate('c'), 'ip' => $_SERVER['REMOTE_ADDR'] ?? ''], JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
) !== false;

if (!$mailed && !$logged) {
    respond(false, 'We couldn\'t send your enquiry right now. Please email ' . CONTACT['email'] . '.', [], $isAjax, 500);
}

$_SESSION['last_enquiry'] = $now;
respond(true, 'Thank you. Your enquiry has been sent and our team will be in touch.', [], $isAjax);
