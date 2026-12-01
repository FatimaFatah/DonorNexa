<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function appBase(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $dir = rtrim(dirname($script), '/');

    return $dir === '.' ? '' : $dir;
}

function url(string $path = ''): string
{
    return appBase() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . $path;
    $version = is_file($file) ? filemtime($file) : time();

    return url('assets/' . $path) . '?v=' . $version;
}

function apiUrl(string $endpoint): string
{
    return dirname(appBase()) . '/api/' . ltrim($endpoint, '/');
}

function icon(string $name, string $class = ''): string
{
    static $paths = [
        'drop'      => 'M12 3s6 6.2 6 10.5A6 6 0 0 1 6 13.5C6 9.2 12 3 12 3z',
        'users'     => 'M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z'
            . 'M22 19v-1a4 4 0 0 0-3-3.9M16 4.1a3.5 3.5 0 0 1 0 6.8',
        'hospital'  => 'M3 21V8l9-5 9 5v13M9 21v-5h6v5M12 8v4M10 10h4',
        'heart'     => 'M12 20s-7.5-4.6-9.5-9.2A5.2 5.2 0 0 1 12 6.6a5.2 5.2 0 0 1 9.5 4.2C19.5 15.4 12 20 12 20z',
        'megaphone' => 'M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1zM16 9a4 4 0 0 1 0 6',
        'clock'     => 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z',
        'arrow'     => 'M5 12h14M13 6l6 6-6 6',
        'bell'      => 'M18 16V11a6 6 0 0 0-12 0v5l-2 2h16zM10 21h4',
        'shield'    => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z',
        'check'     => 'M5 12l4 4 9-9',
        'pin'       => 'M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11zM12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
        'user'      => 'M20 21v-1a6 6 0 0 0-6-6H10a6 6 0 0 0-6 6v1M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
        'plus'      => 'M12 5v14M5 12h14',
        'grid'      => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
        'clipboard' => 'M9 4h6v3H9zM8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2',
        'history'   => 'M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 2',
        'gear'      => 'M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83'
            . 'l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4'
            . 'a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3'
            . 'a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06'
            . 'A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33'
            . 'l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09'
            . 'a1.65 1.65 0 0 0-1.51 1z',
        'logout'    => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
        'box'       => 'M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8',
        'list'      => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
        'filePlus'  => 'M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zM14 3v6h6M12 11v6M9 14h6',
        'file'      => 'M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zM14 3v6h6M8 13h8M8 17h8',
        'chart'     => 'M3 3v18h18M7 15l4-4 3 3 5-6',
    ];

    $d = $paths[$name] ?? $paths['drop'];
    $cls = trim('icon ' . $class);

    return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . '<path d="' . $d . '"/></svg>';
}

function maskPhone(string $phone): string
{
    return substr($phone, 0, 4) . '-XXXX' . substr($phone, -3);
}

function fmtDate(?string $value): string
{
    return $value ? date('d M Y', strtotime($value)) : '—';
}

function fmtDateTime(?string $value): string
{
    return $value ? date('d M Y, h:i A', strtotime($value)) : '—';
}

function tagClass(string $status): string
{
    return 'tag tag-' . preg_replace('/[^a-z_]/', '', $status);
}

function label(string $value): string
{
    return ucfirst(str_replace('_', ' ', $value));
}

function fieldError(array $errors, string $key): string
{
    return isset($errors[$key])
        ? '<p class="field-error" id="err-' . e($key) . '">' . e($errors[$key]) . '</p>'
        : '';
}

function invalidAttr(array $errors, string $key): string
{
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="err-' . e($key) . '"' : '';
}

function oldVal(array $old, string $key, string $default = ''): string
{
    return e($old[$key] ?? $default);
}

function sortUrl(string $key, string $currentSort, string $currentDir): string
{
    $dir = ($key === $currentSort && $currentDir === 'DESC') ? 'ASC' : 'DESC';
    $query = array_merge($_GET, ['sort' => $key, 'dir' => $dir, 'page' => 1]);

    return '?' . http_build_query($query);
}

function sortMark(string $key, string $currentSort, string $currentDir): string
{
    if ($key !== $currentSort) {
        return '';
    }

    return $currentDir === 'ASC' ? ' ▲' : ' ▼';
}