<?php

namespace App\Templates;

use App\Enums\SectionType;
use App\Models\Invitation;
use App\Models\Template;
use Illuminate\Support\Facades\View;

/**
 * Reads template manifests and resolves template-specific resources.
 *
 * A template is a folder: resources/views/templates/{key}/
 *   manifest.php          fonts, CSS entry, colour palettes
 *   page.blade.php        page layout (loops over enabled sections)
 *   sections/{type}.blade.php   optional per-section overrides
 * Sections without an override fall back to templates/_shared/sections/{type}.
 */
class TemplateRegistry
{
    private const HEX = '/^#[0-9a-fA-F]{6}$/';

    /** @var array<string, array> */
    private array $manifests = [];

    public function exists(string $key): bool
    {
        return preg_match('/^[a-z0-9_]+$/', $key) === 1
            && is_file($this->manifestPath($key))
            && View::exists("templates.{$key}.page");
    }

    public function manifest(string $key): array
    {
        if (! $this->exists($key)) {
            return $this->baseManifest();
        }

        return $this->manifests[$key] ??= array_replace($this->baseManifest(), require $this->manifestPath($key));
    }

    /** @return array<string, array{label_mr:string,label:string,colors:array<string,string>}> */
    public function palettes(string $key): array
    {
        return $this->manifest($key)['palettes'];
    }

    public function pageView(Template $template): string
    {
        return $this->exists($template->key) ? "templates.{$template->key}.page" : 'templates._base.page';
    }

    /** View for a section: template override → shared → null (section skipped). */
    public function sectionView(string $key, SectionType $type): ?string
    {
        foreach (["templates.{$key}.sections.{$type->value}", "templates._shared.sections.{$type->value}"] as $view) {
            if (View::exists($view)) {
                return $view;
            }
        }

        return null;
    }

    /** Palette key the invitation uses (customer choice if valid, else template default). */
    public function paletteKey(Invitation $invitation): string
    {
        $key = $invitation->template->key;
        $palettes = $this->palettes($key);
        $chosen = $invitation->theme_overrides['palette'] ?? null;
        $default = $invitation->template->default_theme['palette'] ?? array_key_first($palettes);

        return isset($palettes[$chosen]) ? $chosen : (isset($palettes[$default]) ? $default : array_key_first($palettes));
    }

    /** CSS custom properties for the resolved palette (only valid #rrggbb values). */
    public function cssVariables(Invitation $invitation): array
    {
        $colors = $this->palettes($invitation->template->key)[$this->paletteKey($invitation)]['colors'] ?? [];

        return collect($colors)
            ->filter(fn ($value, $name) => preg_match('/^[a-z0-9-]+$/', $name) && preg_match(self::HEX, $value))
            ->mapWithKeys(fn ($value, $name) => ["--{$name}" => $value])
            ->all();
    }

    private function manifestPath(string $key): string
    {
        return resource_path("views/templates/{$key}/manifest.php");
    }

    private function baseManifest(): array
    {
        return [
            'fonts' => 'family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600',
            'css' => 'resources/css/templates/_base.css',
            'palettes' => [
                'default' => [
                    'label' => 'Default', 'label_mr' => 'मूळ',
                    'colors' => ['primary' => '#8c2530', 'accent' => '#d4a12f', 'bg' => '#fbf7f0', 'text' => '#3b2a22'],
                ],
            ],
        ];
    }
}
