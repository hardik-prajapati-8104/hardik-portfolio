<?php

namespace App\Services;

use App\Models\SchemaEntry;

/**
 * Practical checks on a SchemaEntry and the JSON-LD built from it: JSON syntax, required / recommended properties per
 * type, URL and date sanity, and Google rich-result eligibility notes. It is NOT Google's Rich Results Test: a "valid"
 * status means the markup is well-formed and complete, not that Google will show a rich result.
 */
class SchemaValidator
{
    /** type => [required props, recommended props] */
    private const RULES = [
        'Person' => [['name'], ['url', 'image', 'sameAs', 'description']],
        'ProfilePage' => [['mainEntity'], ['name', 'url', 'dateModified']],
        'WebSite' => [['name', 'url'], ['description', 'publisher']],
        'WebPage' => [['name'], ['url', 'description', 'dateModified']],
        'ProfessionalService' => [['name'], ['url', 'description', 'image', 'sameAs']],
        'Organization' => [['name'], ['url', 'logo', 'sameAs', 'description']],
        'Service' => [['name', 'provider'], ['description', 'url', 'image']],
        'CreativeWork' => [['name'], ['description', 'author', 'datePublished', 'image', 'url']],
        'Article' => [['headline'], ['author', 'datePublished', 'dateModified', 'image', 'publisher']],
        'BreadcrumbList' => [['itemListElement'], []],
        'FAQPage' => [['mainEntity'], []],
        'HowTo' => [['name', 'step'], ['description', 'image']],
        'ImageObject' => [['contentUrl'], ['name', 'description', 'creator']],
        'VideoObject' => [['name', 'thumbnailUrl', 'uploadDate'], ['description', 'contentUrl']],
    ];

    private const LABELS = ['mainEntity' => 'main entity', 'itemListElement' => 'breadcrumb items', 'step' => 'steps', 'thumbnailUrl' => 'thumbnail (image URL)', 'contentUrl' => 'content URL (image URL / URL)', 'uploadDate' => 'upload date (date published)', 'datePublished' => 'date published', 'dateModified' => 'date modified', 'sameAs' => 'sameAs URLs', 'logo' => 'logo (image URL)', 'provider' => 'provider (publisher or author name)', 'creator' => 'creator (author name)', 'publisher' => 'publisher', 'author' => 'author', 'image' => 'image', 'url' => 'URL', 'description' => 'description', 'name' => 'name', 'headline' => 'name (used as headline)'];

    public function __construct(private SchemaBuilder $builder) {}

    /** @return array{status: string, errors: string[], warnings: string[], notes: string[], node: array} */
    public function check(SchemaEntry $e): array
    {
        $errors = $warnings = $notes = [];
        $type = (string) $e->schema_type;

        if (! isset(SchemaEntry::TYPES[$type])) {
            $errors[] = 'Choose a supported schema type.';
        }
        if (trim((string) $e->schema_name) === '') {
            $errors[] = 'Schema name is required.';
        }

        // Raw field checks (the builder silently drops bad URLs, so say so here).
        foreach (['schema_url' => 'Schema URL', 'image_url' => 'Image URL'] as $f => $label) {
            if (filled($e->{$f}) && SchemaBuilder::absUrl($e->{$f}) === null) {
                $errors[] = "$label must be a full http(s) URL or a site path starting with /.";
            }
        }
        if (filled($e->schema_id) && ! str_starts_with(trim((string) $e->schema_id), '#') && SchemaBuilder::absUrl($e->schema_id) === null) {
            $errors[] = 'Schema ID must be a URL, a site path or a #fragment.';
        }
        foreach ((array) $e->same_as as $u) {
            if (! is_string($u) || preg_match('#^https?://[^\s<>"\']+$#i', trim($u)) !== 1) {
                $errors[] = 'Every sameAs entry must be a full http(s) URL.';
                break;
            }
        }
        [, $parseError] = SchemaBuilder::parseCustom($e->custom_jsonld);
        if ($parseError) {
            $errors[] = $parseError;
        }
        if ($e->date_published && $e->date_modified && $e->date_modified->lt($e->date_published)) {
            $warnings[] = 'Date modified is earlier than date published.';
        }
        if ($e->date_published && $e->date_published->isFuture()) {
            $warnings[] = 'Date published is in the future.';
        }
        if ($e->placement === 'site' && isset(SchemaEntry::TYPES[$type]) && ! SchemaEntry::TYPES[$type][1]) {
            $errors[] = "$type describes one specific page – assign it to a page instead of the whole site.";
        }
        if ($e->placement === 'page' && blank($e->page_path)) {
            $errors[] = 'Choose the page this markup belongs to.';
        }

        $node = $this->builder->build($e);
        $nodes = isset($node['@graph']) && is_array($node['@graph']) ? $node['@graph'] : [$node];
        foreach ($nodes as $i => $n) {
            $t = is_array($n) ? ($n['@type'] ?? null) : null;
            $prefix = count($nodes) > 1 ? 'Item '.($i + 1).': ' : '';
            if (! is_string($t) || $t === '') {
                $errors[] = $prefix.'Custom JSON-LD needs an "@type".';
                continue;
            }
            if (! isset(self::RULES[$t])) {
                $notes[] = $prefix."\"$t\" is not one of the managed types, so only syntax was checked.";
                continue;
            }
            [$req, $rec] = self::RULES[$t];
            foreach ($req as $p) {
                if (empty($n[$p])) {
                    $errors[] = $prefix."$t is missing required ".(self::LABELS[$p] ?? $p).'.';
                }
            }
            foreach ($rec as $p) {
                if (empty($n[$p])) {
                    $warnings[] = $prefix."Recommended: add ".(self::LABELS[$p] ?? $p).'.';
                }
            }
            $this->typeChecks($t, $n, $prefix, $errors, $warnings);
        }

        $notes = array_merge($notes, $this->eligibilityNotes($type));

        $status = $errors ? 'invalid' : ($warnings ? 'warnings' : 'valid');

        return ['status' => $status, 'errors' => array_values(array_unique($errors)), 'warnings' => array_values(array_unique($warnings)), 'notes' => $notes, 'node' => $node];
    }

    private function typeChecks(string $t, array $n, string $p, array &$errors, array &$warnings): void
    {
        if ($t === 'BreadcrumbList' && ! empty($n['itemListElement'])) {
            $items = $n['itemListElement'];
            count($items) < 2 && $warnings[] = $p.'A breadcrumb trail normally has at least 2 items.';
            foreach ($items as $k => $it) {
                if (empty($it['item']) && $k < count($items) - 1) {
                    $errors[] = $p.'Every breadcrumb except the last needs a valid URL.';
                    break;
                }
            }
        }
        if ($t === 'FAQPage' && ! empty($n['mainEntity']) && count($n['mainEntity']) < 2) {
            $warnings[] = $p.'Add at least 2 question and answer pairs.';
        }
        if ($t === 'HowTo' && ! empty($n['step']) && count($n['step']) < 2) {
            $warnings[] = $p.'A how-to normally has at least 2 steps.';
        }
        if ($t === 'Article' && ! empty($n['headline']) && mb_strlen((string) $n['headline']) >= 110) {
            $warnings[] = $p.'Article headline was shortened to 110 characters.';
        }
    }

    private function eligibilityNotes(string $type): array
    {
        return match ($type) {
            'FAQPage' => ['Google only shows FAQ rich results for well-known government and health sites. The markup is still valid and can help other search engines understand the page.'],
            'HowTo' => ['Google no longer shows How-to rich results. Keep this only if you want the structured steps for other consumers.'],
            'BreadcrumbList' => ['The SEO module can also print a breadcrumb for this page. Use one source per page to avoid duplicates.'],
            'Article' => ['Blog posts may already print Article markup from the Blog module – avoid duplicating it on the same URL.'],
            'ProfessionalService', 'Organization' => ['Google needs a visible, matching business presence for knowledge-panel features; markup alone does not create one.'],
            'Person', 'ProfilePage' => ['Profile markup helps search engines connect your identity; it does not guarantee a rich result or knowledge panel.'],
            default => [],
        };
    }
}
