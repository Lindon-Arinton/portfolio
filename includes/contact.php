<?php
// Handles the contact form: validates the submission, saves it to
// storage/messages.csv, and emails it if the server can send mail.
// Uses Post/Redirect/Get so refreshing the page doesn't resubmit.

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$form = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact'])) {
    $form = [
        'name'    => trim((string) ($_POST['name'] ?? '')),
        'email'   => trim((string) ($_POST['email'] ?? '')),
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];

    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $errors['form'] = 'Your session expired. Please try again.';
    }
    // Honeypot: real visitors never see or fill this field.
    if (!empty($_POST['website'])) {
        $errors['form'] = 'Something went wrong. Please try again.';
    }
    if ($form['name'] === '' || mb_strlen($form['name']) > 100) {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (mb_strlen($form['message']) < 10 || mb_strlen($form['message']) > 5000) {
        $errors['message'] = 'Please write a message (10–5000 characters).';
    }

    if (!$errors) {
        $saved = save_message($form);
        $mailed = send_message($form, $site['email']);

        if ($saved || $mailed) {
            $_SESSION['flash'] = 'Thanks, ' . $form['name'] . '! Your message has been sent. I\'ll get back to you soon.';
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '#contact', true, 303);
            exit;
        }
        $errors['form'] = 'Your message could not be sent. Please email me directly.';
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function save_message(array $form): bool
{
    $file = __DIR__ . '/../storage/messages.csv';
    $handle = @fopen($file, 'a');
    if (!$handle) {
        return false;
    }
    if (filesize($file) === 0) {
        fputcsv($handle, ['date', 'name', 'email', 'message']);
    }
    $ok = fputcsv($handle, [date('c'), $form['name'], $form['email'], $form['message']]) !== false;
    fclose($handle);
    return $ok;
}

function send_message(array $form, string $to): bool
{
    if ($to === '' || str_ends_with($to, '@example.com')) {
        return false;
    }
    // Strip line breaks from header values to prevent header injection.
    $name = str_replace(["\r", "\n"], '', $form['name']);
    $headers = [
        'From'         => $to,
        'Reply-To'     => $name . ' <' . $form['email'] . '>',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    $body = "Name: {$name}\nEmail: {$form['email']}\n\n{$form['message']}\n";
    return @mail($to, 'Portfolio message from ' . $name, $body, $headers);
}
