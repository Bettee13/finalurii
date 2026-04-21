<?php

declare(strict_types=1);

function escape(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function isActivePage(string $currentPage, string $navPage): string
{
    return $currentPage === $navPage ? 'is-active' : '';
}

function handleContactForm(array $input, string $storagePath): array
{
    $name = trim((string) ($input['name'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $message = trim((string) ($input['message'] ?? ''));

    $errors = [];

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address.';
    }

    $messageLength = function_exists('mb_strlen') ? mb_strlen($message) : strlen($message);

    if ($message === '' || $messageLength < 10) {
        $errors[] = 'Please enter a message with at least 10 characters.';
    }

    if ($errors !== []) {
        return [
            'errors' => $errors,
            'success' => null,
            'old' => compact('name', 'email', 'message'),
        ];
    }

    $entry = [
        'name' => $name,
        'email' => $email,
        'message' => $message,
        'submitted_at' => date('c'),
    ];

    $directory = dirname($storagePath);
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $existing = [];
    if (is_file($storagePath)) {
        $decoded = json_decode((string) file_get_contents($storagePath), true);
        if (is_array($decoded)) {
            $existing = $decoded;
        }
    }

    $existing[] = $entry;
    file_put_contents($storagePath, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    return [
        'errors' => [],
        'success' => 'Thanks for reaching out. Your message has been saved successfully.',
        'old' => ['name' => '', 'email' => '', 'message' => ''],
    ];
}