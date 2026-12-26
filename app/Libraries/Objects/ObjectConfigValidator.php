<?php

namespace App\Libraries\Objects;

use Throwable;

/**
 * Canonical server-side contract for Object Instance configuration.
 *
 * The validator deliberately preserves unknown legacy keys. It normalizes
 * known legacy shapes without discarding content, then validates the fields
 * consumed by the current public renderer.
 */
class ObjectConfigValidator
{
    public const TYPES = [
        'cta_button', 'datatable', 'chart', 'statistic', 'calendar',
        'google_drive_album', 'internal_embed', 'html_embed', 'faq',
        'document_library', 'video_gallery', 'announcement', 'testimonial',
        'card_collection',
    ];

    private const MAX_ITEMS = 500;
    private const MAX_COLUMNS = 40;

    /**
     * @return array{valid: bool, config: array, errors: array<string, string>}
     */
    public function validate(string $type, array $config, bool $requireComplete = false): array
    {
        $errors = [];
        if (! in_array($type, self::TYPES, true)) {
            return ['valid' => false, 'config' => $config, 'errors' => ['type' => 'Jenis Object tidak dikenal.']];
        }

        $config = $this->normalize($type, $config);
        $this->text($config, 'title', 'Judul tampilan', 180, $errors);
        $this->text($config, 'description', 'Deskripsi', 2000, $errors);

        switch ($type) {
            case 'cta_button':
                $this->text($config, 'label', 'Label tombol', 120, $errors, $requireComplete);
                $this->url($config, 'url', 'URL tujuan', $errors, $requireComplete);
                break;

            case 'datatable':
                $columns = $this->list($config, 'columns', 'Kolom tabel', $errors, self::MAX_COLUMNS);
                $keys = [];
                foreach ($columns as $i => $column) {
                    if (! is_array($column)) {
                        $errors["columns.$i"] = 'Definisi kolom harus berupa object.';
                        continue;
                    }
                    $key = (string) ($column['key'] ?? '');
                    $label = trim((string) ($column['label'] ?? ''));
                    if (! preg_match('/^[a-z][a-z0-9_]{0,49}$/', $key)) {
                        $errors["columns.$i.key"] = 'Kunci kolom harus diawali huruf kecil dan hanya berisi huruf kecil, angka, atau garis bawah.';
                    } elseif (isset($keys[$key])) {
                        $errors["columns.$i.key"] = 'Kunci kolom harus unik.';
                    }
                    $keys[$key] = true;
                    if ($label === '' || mb_strlen($label) > 120) {
                        $errors["columns.$i.label"] = 'Judul kolom wajib diisi (maks. 120 karakter).';
                    }
                }
                $rows = $this->list($config, 'rows', 'Baris tabel', $errors, self::MAX_ITEMS);
                foreach ($rows as $i => $row) {
                    if (! is_array($row)) {
                        $errors["rows.$i"] = 'Baris harus berupa object dengan pasangan kunci dan nilai.';
                        continue;
                    }
                    foreach ($row as $key => $value) {
                        if (! isset($keys[(string) $key])) {
                            $errors["rows.$i.$key"] = 'Baris menggunakan kunci yang tidak terdaftar pada definisi kolom.';
                        }
                        if (! is_scalar($value) && $value !== null) {
                            $errors["rows.$i.$key"] = 'Nilai sel harus berupa teks atau angka.';
                        } elseif (mb_strlen((string) $value) > 1000) {
                            $errors["rows.$i.$key"] = 'Nilai sel maksimal 1.000 karakter.';
                        }
                    }
                    if ($requireComplete && count(array_intersect_key($row, $keys)) !== count($keys)) {
                        $errors["rows.$i"] = 'Setiap baris harus memiliki nilai untuk seluruh kolom.';
                    }
                }
                if ($requireComplete && $columns === []) {
                    $errors['columns'] = 'Tambahkan minimal satu kolom sebelum mengaktifkan Datatable.';
                }
                break;

            case 'chart':
                $labels = $this->list($config, 'labels', 'Label kategori', $errors, self::MAX_ITEMS);
                foreach ($labels as $i => $label) {
                    if (! is_scalar($label) || trim((string) $label) === '' || mb_strlen((string) $label) > 180) {
                        $errors["labels.$i"] = 'Label kategori wajib berupa teks (maks. 180 karakter).';
                    }
                }
                $series = $this->list($config, 'series', 'Seri grafik', $errors, 20);
                foreach ($series as $i => $entry) {
                    if (! is_array($entry)) {
                        $errors["series.$i"] = 'Seri harus berupa object.';
                        continue;
                    }
                    if (trim((string) ($entry['name'] ?? '')) === '') {
                        $errors["series.$i.name"] = 'Nama seri wajib diisi.';
                    }
                    $values = $entry['data'] ?? [];
                    if (! is_array($values) || ! array_is_list($values)) {
                        $errors["series.$i.data"] = 'Nilai seri harus berupa daftar angka.';
                        continue;
                    }
                    foreach ($values as $j => $value) {
                        if (! is_numeric($value)) {
                            $errors["series.$i.data.$j"] = 'Nilai grafik harus berupa angka.';
                        }
                    }
                    if ($labels !== [] && count($values) !== count($labels)) {
                        $errors["series.$i.data"] = 'Jumlah nilai seri harus sama dengan jumlah label kategori.';
                    }
                }
                if ($requireComplete && ($labels === [] || $series === [])) {
                    $errors['chart'] = 'Grafik memerlukan minimal satu label kategori dan satu seri data.';
                }
                break;

            case 'statistic':
                $this->text($config, 'number_format', 'Format angka', 40, $errors);
                $items = $this->list($config, 'items', 'Metrik statistik', $errors, 100);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Metrik harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'label', "items.$i.label", 'Label metrik', 120, $errors, $requireComplete);
                    $this->itemScalar($item, 'value', "items.$i.value", 'Nilai metrik', 120, $errors, $requireComplete);
                    $this->itemText($item, 'unit', "items.$i.unit", 'Satuan metrik', 40, $errors);
                    $this->itemText($item, 'source', "items.$i.source", 'Definisi / sumber metrik', 500, $errors, $requireComplete);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu metrik statistik.', $requireComplete, $errors);
                break;

            case 'calendar':
                $this->text($config, 'timezone', 'Zona waktu', 80, $errors);
                $timezone = trim((string) ($config['timezone'] ?? ''));
                if ($timezone !== '' && ! in_array($timezone, \DateTimeZone::listIdentifiers(), true) && $timezone !== 'UTC') {
                    $errors['timezone'] = 'Zona waktu harus menggunakan identifier IANA yang valid.';
                }
                $this->text($config, 'date_format', 'Format tanggal', 40, $errors);
                $items = $this->list($config, 'items', 'Agenda kalender', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Agenda harus berupa object.';
                        continue;
                    }
                    $date = trim((string) ($item['date'] ?? $item['start'] ?? ''));
                    $title = trim((string) ($item['title'] ?? $item['label'] ?? ''));
                    if ($date !== '' && ! $this->validDate($date)) {
                        $errors["items.$i.date"] = 'Tanggal agenda tidak valid; gunakan YYYY-MM-DD atau ISO datetime.';
                    } elseif ($requireComplete && $date === '') {
                        $errors["items.$i.date"] = 'Tanggal agenda wajib diisi.';
                    }
                    $end = trim((string) ($item['end'] ?? ''));
                    if ($end !== '' && ! $this->validDate($end)) {
                        $errors["items.$i.end"] = 'Tanggal/waktu selesai tidak valid; gunakan YYYY-MM-DD atau ISO datetime.';
                    } elseif ($date !== '' && $end !== '' && $this->validDate($date) && $this->validDate($end)) {
                        try {
                            $zone = new \DateTimeZone($timezone !== '' ? $timezone : 'UTC');
                            $startAt = new \DateTimeImmutable($date, $zone);
                            $endAt = new \DateTimeImmutable($end, $zone);
                            if ($endAt < $startAt) {
                                $errors["items.$i.end"] = 'Waktu selesai harus sama dengan atau setelah waktu mulai.';
                            }
                        } catch (\Throwable) {
                            $errors["items.$i.end"] = 'Rentang tanggal/waktu agenda tidak valid.';
                        }
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Nama kegiatan', 180, $errors, $requireComplete);
                    $this->itemText($item, 'description', "items.$i.description", 'Deskripsi agenda', 2000, $errors);
                    if ($requireComplete && $title === '') {
                        $errors["items.$i.title"] = 'Nama kegiatan wajib diisi.';
                    }
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu agenda sebelum mengaktifkan Kalender.', $requireComplete, $errors);
                break;

            case 'google_drive_album':
                $this->url($config, 'folder_url', 'URL folder Google Drive', $errors);
                if (! empty($config['folder_url']) && ! $this->isGoogleDriveUrl((string) $config['folder_url'])) {
                    $errors['folder_url'] = 'URL folder harus berasal dari drive.google.com atau docs.google.com.';
                }
                $items = $this->list($config, 'items', 'Foto album', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Data foto harus berupa object.';
                        continue;
                    }
                    $this->itemUrl($item, 'image_url', "items.$i.image_url", 'URL gambar', $errors, $requireComplete);
                    $this->itemText($item, 'caption', "items.$i.caption", 'Keterangan foto', 500, $errors);
                }
                if ($requireComplete && trim((string) ($config['folder_url'] ?? '')) === '' && $items === []) {
                    $errors['items'] = 'Isi URL folder Google Drive atau tambahkan minimal satu foto.';
                }
                break;

            case 'internal_embed':
                $path = trim((string) ($config['url'] ?? ''));
                // Existing V1 instances may contain HTTPS URLs from the first form;
                // keep them readable while new relative paths remain same-origin.
                if ($path !== '' && ! $this->isLocalPath($path) && ! $this->isHttpsUrl($path)) {
                    $errors['url'] = 'URL Embed Internal harus HTTPS atau path relatif satu-origin.';
                } elseif ($requireComplete && $path === '') {
                    $errors['url'] = 'URL internal wajib diisi.';
                }
                break;

            case 'html_embed':
                $html = (string) ($config['html'] ?? '');
                if (mb_strlen($html) > 100000) {
                    $errors['html'] = 'Konten HTML maksimal 100.000 karakter.';
                } elseif ($requireComplete && trim(strip_tags($html)) === '') {
                    $errors['html'] = 'Konten HTML wajib diisi sebelum diaktifkan.';
                }
                break;

            case 'faq':
                $items = $this->list($config, 'items', 'FAQ', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'FAQ harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'question', "items.$i.question", 'Pertanyaan', 500, $errors, $requireComplete);
                    $this->itemText($item, 'answer', "items.$i.answer", 'Jawaban', 5000, $errors, $requireComplete);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu pasangan pertanyaan dan jawaban.', $requireComplete, $errors);
                break;

            case 'document_library':
                $items = $this->list($config, 'items', 'Dokumen', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Dokumen harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Nama dokumen', 180, $errors, $requireComplete);
                    $this->itemText($item, 'description', "items.$i.description", 'Keterangan dokumen', 2000, $errors);
                    $this->itemUrl($item, 'url', "items.$i.url", 'URL dokumen', $errors, $requireComplete);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu dokumen.', $requireComplete, $errors);
                break;

            case 'video_gallery':
                $items = $this->list($config, 'items', 'Video', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Video harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Judul video', 180, $errors, $requireComplete);
                    $this->itemText($item, 'description', "items.$i.description", 'Keterangan video', 2000, $errors);
                    $this->itemUrl($item, 'video_url', "items.$i.video_url", 'URL video', $errors, $requireComplete);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu video.', $requireComplete, $errors);
                break;

            case 'announcement':
                $items = $this->list($config, 'items', 'Pengumuman', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Pengumuman harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Judul pengumuman', 180, $errors, $requireComplete);
                    $this->itemText($item, 'description', "items.$i.description", 'Isi pengumuman', 5000, $errors, $requireComplete);
                    $date = trim((string) ($item['date'] ?? ''));
                    if ($date !== '' && ! $this->validDate($date)) {
                        $errors["items.$i.date"] = 'Tanggal pengumuman tidak valid; gunakan YYYY-MM-DD atau ISO datetime.';
                    }
                    $this->itemUrl($item, 'url', "items.$i.url", 'URL terkait', $errors);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu pengumuman.', $requireComplete, $errors);
                break;

            case 'testimonial':
                $items = $this->list($config, 'items', 'Testimoni', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Testimoni harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Atribusi', 180, $errors);
                    $this->itemText($item, 'description', "items.$i.description", 'Isi testimoni', 3000, $errors, $requireComplete);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu testimoni.', $requireComplete, $errors);
                break;

            case 'card_collection':
                $items = $this->list($config, 'items', 'Kartu konten', $errors, self::MAX_ITEMS);
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        $errors["items.$i"] = 'Kartu harus berupa object.';
                        continue;
                    }
                    $this->itemText($item, 'title', "items.$i.title", 'Judul kartu', 180, $errors, $requireComplete);
                    $this->itemText($item, 'description', "items.$i.description", 'Deskripsi kartu', 2000, $errors);
                    $this->itemUrl($item, 'image_url', "items.$i.image_url", 'URL gambar', $errors);
                    $this->itemUrl($item, 'url', "items.$i.url", 'URL tujuan', $errors);
                }
                $this->requireItems($items, 'items', 'Tambahkan minimal satu kartu.', $requireComplete, $errors);
                break;
        }

        return ['valid' => $errors === [], 'config' => $config, 'errors' => $errors];
    }

    /**
     * Normalize legacy Datatable column names and positional row arrays.
     * Existing unknown keys are intentionally retained for forward compatibility.
     */
    public function normalize(string $type, array $config): array
    {
        foreach (['title', 'description', 'label', 'url', 'folder_url', 'html'] as $key) {
            if (isset($config[$key]) && is_string($config[$key])) {
                $config[$key] = trim($config[$key]);
            }
        }

        if ($type === 'google_drive_album' && empty($config['folder_url']) && ! empty($config['url'])) {
            $config['folder_url'] = $config['url'];
        }

        if ($type === 'datatable' && is_array($config['columns'] ?? null)) {
            $aliases = [];
            $keys = [];
            $used = [];

            foreach ($config['columns'] as $index => $column) {
                if (is_array($column)) {
                    $label = trim((string) ($column['label'] ?? $column['name'] ?? $column['title'] ?? ''));
                    $oldKey = (string) ($column['key'] ?? '');
                } elseif (is_scalar($column)) {
                    $label = trim((string) $column);
                    $oldKey = '';
                    $column = [];
                } else {
                    $label = '';
                    $oldKey = '';
                    $column = [];
                }

                $candidate = $oldKey;
                if (! preg_match('/^[a-z][a-z0-9_]{0,49}$/', $candidate) || isset($used[$candidate])) {
                    $candidate = $this->legacyColumnKey($label !== '' ? $label : $oldKey, (int) $index);
                }
                $base = $candidate;
                $suffix = 2;
                while (isset($used[$candidate])) {
                    $tail = '_' . $suffix++;
                    $candidate = substr($base, 0, 50 - strlen($tail)) . $tail;
                }

                $column['key'] = $candidate;
                if ($label !== '') {
                    $column['label'] = $label;
                }
                $config['columns'][$index] = $column;
                $used[$candidate] = true;
                $keys[$index] = $candidate;
                if ($oldKey !== '') {
                    $aliases[$oldKey] = $candidate;
                }
                if ($label !== '') {
                    $aliases[$label] = $candidate;
                }
            }

            foreach (is_array($config['rows'] ?? null) ? $config['rows'] : [] as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $mapped = [];
                if (array_is_list($row)) {
                    foreach ($row as $columnIndex => $value) {
                        if (isset($keys[$columnIndex])) {
                            $mapped[$keys[$columnIndex]] = $value;
                        }
                    }
                } else {
                    foreach ($row as $oldKey => $value) {
                        $newKey = $aliases[(string) $oldKey] ?? (string) $oldKey;
                        $mapped[$newKey] = $value;
                    }
                }
                $config['rows'][$index] = $mapped;
            }
        }

        return $config;
    }

    private function legacyColumnKey(string $value, int $index): string
    {
        $key = strtolower(trim($value));
        $key = preg_replace('/[^a-z0-9]+/', '_', $key) ?? '';
        $key = trim($key, '_');
        if ($key === '' || ! preg_match('/^[a-z]/', $key)) {
            $key = 'column_' . ($index + 1);
        }
        return substr($key, 0, 50);
    }

    private function text(array $config, string $key, string $label, int $max, array &$errors, bool $required = false): void
    {
        if (! array_key_exists($key, $config)) {
            if ($required) $errors[$key] = $label . ' wajib diisi.';
            return;
        }
        if (! is_string($config[$key]) && ! is_numeric($config[$key])) {
            $errors[$key] = $label . ' harus berupa teks.';
            return;
        }
        $value = trim((string) $config[$key]);
        if (mb_strlen($value) > $max) $errors[$key] = $label . ' maksimal ' . $max . ' karakter.';
        if ($required && $value === '') $errors[$key] = $label . ' wajib diisi.';
    }

    private function url(array $config, string $key, string $label, array &$errors, bool $required = false): void
    {
        if (isset($config[$key]) && ! is_scalar($config[$key])) {
            $errors[$key] = $label . ' harus berupa URL teks.';
            return;
        }
        $value = trim((string) ($config[$key] ?? ''));
        if ($value === '') {
            if ($required) $errors[$key] = $label . ' wajib diisi.';
            return;
        }
        if (! $this->isSafeUrl($value)) $errors[$key] = $label . ' harus berupa URL HTTPS atau path relatif satu-origin.';
    }

    private function itemText(array $item, string $key, string $path, string $label, int $max, array &$errors, bool $required = false): void
    {
        if (! array_key_exists($key, $item)) {
            if ($required) $errors[$path] = $label . ' wajib diisi.';
            return;
        }
        if (! is_scalar($item[$key])) {
            $errors[$path] = $label . ' harus berupa teks.';
            return;
        }
        $value = trim((string) $item[$key]);
        if (mb_strlen($value) > $max) $errors[$path] = $label . ' maksimal ' . $max . ' karakter.';
        if ($required && $value === '') $errors[$path] = $label . ' wajib diisi.';
    }

    private function itemScalar(array $item, string $key, string $path, string $label, int $max, array &$errors, bool $required = false): void
    {
        if (! array_key_exists($key, $item)) {
            if ($required) $errors[$path] = $label . ' wajib diisi.';
            return;
        }
        if (! is_scalar($item[$key])) {
            $errors[$path] = $label . ' harus berupa teks atau angka.';
            return;
        }
        if (mb_strlen((string) $item[$key]) > $max) $errors[$path] = $label . ' maksimal ' . $max . ' karakter.';
        if ($required && trim((string) $item[$key]) === '') $errors[$path] = $label . ' wajib diisi.';
    }

    private function itemUrl(array $item, string $key, string $path, string $label, array &$errors, bool $required = false): void
    {
        if (isset($item[$key]) && ! is_scalar($item[$key])) {
            $errors[$path] = $label . ' harus berupa URL teks.';
            return;
        }
        $value = trim((string) ($item[$key] ?? ''));
        if ($value === '') {
            if ($required) $errors[$path] = $label . ' wajib diisi.';
            return;
        }
        if (! $this->isSafeUrl($value)) $errors[$path] = $label . ' harus berupa URL HTTPS atau path relatif satu-origin.';
    }

    private function list(array $config, string $key, string $label, array &$errors, int $max): array
    {
        if (! array_key_exists($key, $config)) return [];
        if (! is_array($config[$key]) || ! array_is_list($config[$key])) {
            $errors[$key] = $label . ' harus berupa daftar.';
            return [];
        }
        if (count($config[$key]) > $max) $errors[$key] = $label . ' maksimal ' . $max . ' item.';
        return $config[$key];
    }

    private function requireItems(array $items, string $key, string $message, bool $required, array &$errors): void
    {
        if ($required && $items === []) $errors[$key] = $message;
    }

    private function isSafeUrl(string $url): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20\\\\]/', $url)) return false;
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) return true;
        $parts = parse_url($url);
        return is_array($parts)
            && strtolower((string) ($parts['scheme'] ?? '')) === 'https'
            && ! empty($parts['host'])
            && $this->isValidHttpsHost((string) $parts['host'])
            && ! isset($parts['user'])
            && ! isset($parts['pass']);
    }

    private function isValidHttpsHost(string $host): bool
    {
        if (str_starts_with($host, '[') && str_ends_with($host, ']')) {
            return filter_var(substr($host, 1, -1), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
        }

        if (str_contains($host, ':')) return false;
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) return true;

        return preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\\.)*[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/i', $host) === 1;
    }

    private function isLocalPath(string $path): bool
    {
        return str_starts_with($path, '/')
            && ! str_starts_with($path, '//')
            && ! preg_match('/[\x00-\x20\\\\]/', $path)
            && parse_url($path, PHP_URL_SCHEME) === null;
    }

    private function isHttpsUrl(string $url): bool
    {
        if (preg_match('/[\x00-\x20\\\\]/', $url)) return false;
        $parts = parse_url($url);
        return is_array($parts)
            && strtolower((string) ($parts['scheme'] ?? '')) === 'https'
            && ! empty($parts['host'])
            && $this->isValidHttpsHost((string) $parts['host'])
            && ! isset($parts['user'])
            && ! isset($parts['pass']);
    }

    private function isGoogleDriveUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        return in_array($host, ['drive.google.com', 'docs.google.com'], true);
    }

    private function validDate(string $date): bool
    {
        if (! preg_match('/^(\\d{4})-(\\d{2})-(\\d{2})(?:[T ](\\d{2}):(\\d{2})(?::(\\d{2})(?:\\.(\\d{1,6}))?)?(Z|[+-]\\d{2}:\\d{2})?)?$/', $date, $parts)) {
            return false;
        }

        if (! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return false;
        }

        if (isset($parts[4]) && $parts[4] !== '') {
            if ((int) $parts[4] > 23 || (int) $parts[5] > 59 || (isset($parts[6]) && $parts[6] !== '' && (int) $parts[6] > 59)) {
                return false;
            }
        }

        $offset = $parts[8] ?? '';
        if ($offset !== '' && $offset !== 'Z') {
            $offsetHour = (int) substr($offset, 1, 2);
            $offsetMinute = (int) substr($offset, 4, 2);
            if ($offsetHour > 14 || $offsetMinute > 59 || ($offsetHour === 14 && $offsetMinute !== 0)) {
                return false;
            }
        }

        return true;
    }
}