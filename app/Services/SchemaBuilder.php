<?php

namespace App\Services;

use App\Models\SchemaEntry;

/**
 * Turns a SchemaEntry into a schema.org JSON-LD node. Only the properties that belong to the chosen type are written;
 * empty values are dropped; URLs must be http(s) (site paths are made absolute). Never throws.
 */
class SchemaBuilder
{
    public const FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

    public static function absUrl(?string $u): ?string
    {
        $u = trim((string) $u);
        if ($u === '') {
            return null;
        }
        if (str_starts_with($u, '/') && ! str_starts_with($u, '//') && ! preg_match('/\s/', $u)) {
            return url($u);
        }

        return preg_match('#^https?://[^\s<>"\']+$#i', $u) ? $u : null;
    }

    /** Decodes the custom JSON-LD field. @return array{0: ?array, 1: ?string} [data, error] */
    public static function parseCustom(?string $raw): array
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return [null, null];
        }
        // Allow a pasted <script type="application/ld+json"> wrapper.
        $raw = preg_replace('#^\s*<script[^>]*>|</script>\s*$#i', '', $raw);
        $data = json_decode(trim($raw), true, 32);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [null, 'Custom JSON-LD is not valid JSON: '.json_last_error_msg().'.'];
        }
        if (! is_array($data)) {
            return [null, 'Custom JSON-LD must be a JSON object (or an array of objects).'];
        }

        return [$data, null];
    }

    public function build(SchemaEntry $e): array
    {
        $type = array_key_exists($e->schema_type, SchemaEntry::TYPES) ? $e->schema_type : 'WebPage';
        $node = ['@context' => 'https://schema.org', '@type' => $type];

        $id = trim((string) $e->schema_id);
        if ($id !== '') {
            $node['@id'] = str_starts_with($id, '#') ? (self::absUrl($e->schema_url) ?? url('/')).$id : (self::absUrl($id) ?? '');
        }

        $name = trim((string) $e->schema_name);
        $desc = trim((string) $e->schema_description);
        $url = self::absUrl($e->schema_url);
        $img = self::absUrl($e->image_url);
        $same = array_values(array_unique(array_filter(array_map(fn ($u) => self::absUrl(is_string($u) ? $u : ''), (array) $e->same_as))));
        $pub = $e->date_published?->format('Y-m-d');
        $mod = $e->date_modified?->format('Y-m-d');
        $author = $e->author_name ? ['@type' => 'Person', 'name' => $e->author_name] : null;
        $publisher = $e->publisher_name ? ['@type' => 'Organization', 'name' => $e->publisher_name] : null;

        switch ($type) {
            case 'Person':
                $node += ['name' => $name, 'description' => $desc, 'url' => $url, 'image' => $img, 'sameAs' => $same];
                break;
            case 'ProfilePage':
                $node += [
                    'name' => $name, 'description' => $desc, 'url' => $url, 'dateCreated' => $pub, 'dateModified' => $mod,
                    'mainEntity' => ['@type' => 'Person', 'name' => $e->author_name ?: $name, 'image' => $img, 'sameAs' => $same, 'description' => $desc],
                ];
                break;
            case 'WebSite':
                $node += ['name' => $name, 'url' => $url ?? url('/'), 'description' => $desc, 'publisher' => $publisher ?? $author, 'sameAs' => $same];
                break;
            case 'WebPage':
                $node += [
                    'name' => $name, 'description' => $desc, 'url' => $url, 'primaryImageOfPage' => $img ? ['@type' => 'ImageObject', 'url' => $img] : null,
                    'datePublished' => $pub, 'dateModified' => $mod, 'author' => $author, 'publisher' => $publisher,
                    'isPartOf' => ['@type' => 'WebSite', 'url' => url('/')],
                ];
                break;
            case 'ProfessionalService':
            case 'Organization':
                $node += ['name' => $name, 'description' => $desc, 'url' => $url, ($type === 'Organization' ? 'logo' : 'image') => $img, 'founder' => $author, 'sameAs' => $same];
                break;
            case 'Service':
                $node += ['name' => $name, 'description' => $desc, 'url' => $url, 'image' => $img, 'provider' => $publisher ?? $author, 'sameAs' => $same];
                break;
            case 'CreativeWork':
                $node += [
                    'name' => $name, 'description' => $desc, 'url' => $url, 'image' => $img, 'author' => $author, 'publisher' => $publisher,
                    'datePublished' => $pub, 'dateModified' => $mod, 'sameAs' => $same,
                ];
                break;
            case 'Article':
                $node += [
                    'headline' => mb_substr($name, 0, 110), 'description' => $desc, 'image' => $img ? [$img] : null, 'author' => $author, 'publisher' => $publisher,
                    'datePublished' => $pub, 'dateModified' => $mod ?? $pub,
                    'mainEntityOfPage' => $url ? ['@type' => 'WebPage', '@id' => $url] : null,
                ];
                break;
            case 'BreadcrumbList':
                $items = [];
                foreach ((array) $e->breadcrumb_items as $row) {
                    $n = trim((string) ($row['name'] ?? ''));
                    if ($n === '') {
                        continue;
                    }
                    $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $n, 'item' => self::absUrl($row['url'] ?? '')];
                }
                $node += ['name' => $name, 'itemListElement' => $items];
                break;
            case 'FAQPage':
                $qa = [];
                foreach ((array) $e->faq_items as $row) {
                    $q = trim((string) ($row['question'] ?? ''));
                    $a = trim(strip_tags((string) ($row['answer'] ?? '')));
                    if ($q !== '' && $a !== '') {
                        $qa[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
                    }
                }
                $node += ['name' => $name, 'url' => $url, 'mainEntity' => $qa];
                break;
            case 'HowTo':
                $steps = [];
                foreach ((array) $e->howto_steps as $row) {
                    $n = trim((string) ($row['name'] ?? ''));
                    $t = trim((string) ($row['text'] ?? ''));
                    if ($n !== '' || $t !== '') {
                        $steps[] = ['@type' => 'HowToStep', 'name' => $n ?: mb_substr($t, 0, 80), 'text' => $t ?: $n];
                    }
                }
                $node += ['name' => $name, 'description' => $desc, 'image' => $img, 'step' => $steps];
                break;
            case 'ImageObject':
                $node += [
                    'name' => $name, 'description' => $desc, 'contentUrl' => $img, 'url' => $url, 'creator' => $author,
                    'datePublished' => $pub, 'creditText' => $e->publisher_name,
                ];
                break;
            case 'VideoObject':
                $node += [
                    'name' => $name, 'description' => $desc, 'thumbnailUrl' => $img ? [$img] : null, 'uploadDate' => $pub,
                    'contentUrl' => $url, 'author' => $author, 'publisher' => $publisher,
                ];
                break;
        }

        // Additional properties: key / value pairs; a value starting with { or [ is read as JSON.
        foreach ((array) $e->additional_properties as $row) {
            $k = trim((string) ($row['key'] ?? ''));
            $v = trim((string) ($row['value'] ?? ''));
            if ($v === '' || ! preg_match('/^[A-Za-z][A-Za-z0-9]{0,59}$/', $k)) {
                continue;
            }
            if ($v[0] === '{' || $v[0] === '[') {
                $d = json_decode($v, true, 16);
                $v = json_last_error() === JSON_ERROR_NONE ? $d : $v;
            }
            $node[$k] = $v;
        }

        // Custom JSON-LD: merged over the generated node (top-level keys win) or, when "custom only" is on, used instead.
        [$custom] = self::parseCustom($e->custom_jsonld);
        if ($custom) {
            $isList = array_is_list($custom);
            if ($e->custom_only) {
                $node = $isList ? ['@context' => 'https://schema.org', '@graph' => $custom] : $custom + ['@context' => 'https://schema.org'];
            } elseif (! $isList) {
                $node = array_replace($node, $custom);
                $node['@context'] = $node['@context'] ?? 'https://schema.org';
            }
        }

        return self::clean($node);
    }

    public static function clean(mixed $v): mixed
    {
        if (is_string($v)) {
            return trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '');
        }
        if (! is_array($v)) {
            return $v;
        }
        $out = [];
        foreach ($v as $k => $x) {
            $x = self::clean($x);
            if ($x === null || $x === '' || $x === []) {
                continue;
            }
            $out[$k] = $x;
        }

        return array_is_list($v) ? array_values($out) : $out;
    }

    public function toJson(array $node, bool $pretty = false): string
    {
        return (string) json_encode($node, self::FLAGS | ($pretty ? JSON_PRETTY_PRINT : 0));
    }
}
