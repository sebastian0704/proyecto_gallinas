<?php
declare(strict_types=1);

function respond(bool $success, mixed $data = null, ?string $error = null, int $status = 200): void
{
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'error' => $error,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function readJsonInput(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);

    if (!is_array($data)) {
        respond(false, null, 'JSON invalido', 400);
    }

    return $data;
}

function value(array $data, string $key, mixed $default = null): mixed
{
    return array_key_exists($key, $data) ? $data[$key] : $default;
}

function requireValue(array $data, string $key): mixed
{
    $val = value($data, $key);
    if ($val === null || $val === '') {
        respond(false, null, "Falta el campo {$key}", 422);
    }

    return $val;
}

function nullableDate(mixed $date): ?string
{
    if ($date === null || $date === '' || $date === '0000-00-00') {
        return null;
    }

    return (string) $date;
}
