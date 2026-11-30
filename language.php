<?php
declare(strict_types=1);

function language_code(): string
{
    $code = strtoupper((string) ($_SESSION['language_code'] ?? 'FR'));

    return in_array($code, ['FR', 'EN'], true) ? $code : 'FR';
}

function lang_text(string $source, array $parameters = []): string
{
    static $translations = null;

    if (language_code() === 'EN') {
        $translations ??= require __DIR__ . '/translations.php';
        $source = $translations[$source] ?? $source;
    }

    foreach ($parameters as $name => $value) {
        $source = str_replace(
            '{' . $name . '}',
            is_scalar($value) ? (string) $value : '',
            $source
        );
    }

    return htmlspecialchars($source, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
