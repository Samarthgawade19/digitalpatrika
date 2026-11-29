<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SectionType;
use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Services\ActivityLogger;
use App\Templates\TemplateRegistry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Template records. A template's design lives in code (resources/views/templates/{key});
 * admins register those folders and manage names, availability, defaults and order.
 */
class TemplateController extends Controller
{
    public function __construct(
        private TemplateRegistry $registry,
        private ActivityLogger $activity,
    ) {}

    public function index(): View
    {
        $templates = Template::withTrashed()->withCount('invitations')->orderBy('sort_order')->get();

        return view('admin.templates.index', [
            'templates' => $templates,
            'unregistered' => $this->unregisteredFolders($templates->pluck('key')->all()),
            'registry' => $this->registry,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', Rule::in($this->unregisteredFolders(Template::withTrashed()->pluck('key')->all()))],
            'name' => ['required', 'string', 'max:100'],
            'name_mr' => ['nullable', 'string', 'max:150'],
        ]);

        $template = Template::create($data + [
            'is_active' => false,
            'sort_order' => (int) Template::max('sort_order') + 1,
            'default_theme' => ['palette' => array_key_first($this->registry->palettes($data['key']))],
        ]);
        $this->syncSectionDefaults($template, array_map(fn ($t) => ['type' => $t->value, 'enabled' => $t !== SectionType::Rsvp], SectionType::cases()));
        $this->activity->log('admin.template_registered', $template, ['key' => $template->key]);

        return redirect()->route('admin.templates.edit', $template)->with('success', __('admin.common.saved'));
    }

    public function edit(Template $template): View
    {
        return view('admin.templates.edit', [
            'template' => $template->load('sections'),
            'palettes' => $this->registry->palettes($template->key),
            'folderExists' => $this->registry->exists($template->key),
        ]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $palettes = array_keys($this->registry->palettes($template->key));
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_mr' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'description_mr' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'is_premium' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000'],
            'palette' => ['required', 'string', Rule::in($palettes)],
            'sections' => ['required', 'array'],
            'sections.*.type' => ['required', 'distinct', Rule::enum(SectionType::class)],
            'sections.*.enabled' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($template, $data) {
            $template->fill([
                'name' => $data['name'],
                'name_mr' => $data['name_mr'] ?? null,
                'description' => $data['description'] ?? null,
                'description_mr' => $data['description_mr'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? false),
                'is_premium' => (bool) ($data['is_premium'] ?? false),
                'sort_order' => $data['sort_order'],
                'default_theme' => array_merge($template->default_theme ?? [], ['palette' => $data['palette']]),
            ])->save();

            $this->syncSectionDefaults($template, array_values($data['sections']));
        });

        $this->activity->log('admin.template_updated', $template, ['key' => $template->key, 'active' => $template->is_active]);

        return back()->with('success', __('admin.common.saved'));
    }

    /** @param list<array{type:string, enabled?:mixed}> $sections in display order */
    private function syncSectionDefaults(Template $template, array $sections): void
    {
        foreach ($sections as $i => $s) {
            $template->sections()->updateOrCreate(
                ['section_type' => $s['type']],
                ['is_default_enabled' => (bool) ($s['enabled'] ?? false), 'sort_order' => ($i + 1) * 10],
            );
        }
    }

    /** Template folders present in code but not yet registered in the database. */
    private function unregisteredFolders(array $registeredKeys): array
    {
        $folders = glob(resource_path('views/templates/*'), GLOB_ONLYDIR) ?: [];

        return collect($folders)
            ->map(fn ($dir) => basename($dir))
            ->filter(fn ($key) => ! str_starts_with($key, '_') && $this->registry->exists($key) && ! in_array($key, $registeredKeys, true))
            ->values()
            ->all();
    }
}
