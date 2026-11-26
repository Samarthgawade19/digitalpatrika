<?php

namespace Database\Seeders;

use App\Enums\SectionType;
use App\Models\Template;
use Illuminate\Database\Seeder;

/**
 * The three launch templates. `key` maps to resources/views/templates/{key}.
 * Theme tokens and section order are data, editable later from the admin panel.
 */
class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'paramparik',
                'name' => 'Paramparik (Traditional)',
                'name_mr' => 'पारंपरिक',
                'description' => 'Traditional Marathi style with video hero, Ganesha motif and colourful event panels.',
                'description_mr' => 'पारंपरिक मराठी शैली — व्हिडिओ पार्श्वभूमी, श्री गणेश व रंगीत कार्यक्रम.',
                'default_theme' => ['palette' => 'kunku', 'primary' => '#b3123f', 'accent' => '#d4a12f', 'background' => '#2a0d14'],
                'is_premium' => false,
                'sort_order' => 1,
                'sections' => [
                    SectionType::Hero, SectionType::Couple, SectionType::Introduction, SectionType::Countdown,
                    SectionType::Gallery, SectionType::Events, SectionType::Venue, SectionType::Map,
                    SectionType::Family, SectionType::Video, SectionType::Message, SectionType::Music, SectionType::Footer,
                ],
            ],
            [
                'key' => 'adhunik',
                'name' => 'Adhunik (Modern)',
                'name_mr' => 'आधुनिक',
                'description' => 'Modern, elegant ivory and blush design with a timeline of events.',
                'description_mr' => 'आधुनिक व मोहक — हस्तिदंती रंग, नाजूक रेषा आणि कार्यक्रमांची टाइमलाइन.',
                'default_theme' => ['palette' => 'gulabi', 'primary' => '#7a4b5a', 'accent' => '#c9a27e', 'background' => '#fbf7f4'],
                'is_premium' => false,
                'sort_order' => 2,
                'sections' => [
                    SectionType::Hero, SectionType::Message, SectionType::Couple, SectionType::WeddingDate,
                    SectionType::Countdown, SectionType::Events, SectionType::Gallery, SectionType::Video,
                    SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Music, SectionType::Footer,
                ],
            ],
            [
                'key' => 'rajeshahi',
                'name' => 'Rajeshahi (Royal)',
                'name_mr' => 'राजेशाही',
                'description' => 'Premium royal design in deep purple and gold with palace arches.',
                'description_mr' => 'राजेशाही थाट — गडद जांभळा व सोनेरी रंग, महिरपी कमानी.',
                'default_theme' => ['palette' => 'jambhala', 'primary' => '#d9b45a', 'accent' => '#d9b45a', 'background' => '#1d1027'],
                'is_premium' => true,
                'sort_order' => 3,
                'sections' => [
                    SectionType::Hero, SectionType::Introduction, SectionType::Couple, SectionType::Family,
                    SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Venue,
                    SectionType::Map, SectionType::Gallery, SectionType::Video, SectionType::Message,
                    SectionType::Music, SectionType::Footer,
                ],
            ],
        ];

        foreach ($templates as $data) {
            $sections = $data['sections'];
            unset($data['sections']);

            // Preview screenshots live in public/images/templates/{key}.webp
            $preview = "images/templates/{$data['key']}.webp";
            $data['preview_image_path'] = is_file(public_path($preview)) ? $preview : null;

            $template = Template::updateOrCreate(['key' => $data['key']], $data + ['is_active' => true]);

            foreach ($sections as $i => $type) {
                $template->sections()->updateOrCreate(
                    ['section_type' => $type->value],
                    ['is_default_enabled' => true, 'sort_order' => ($i + 1) * 10],
                );
            }
            // Sections not listed by the template exist but start disabled (e.g. RSVP).
            foreach (SectionType::cases() as $type) {
                if (! in_array($type, $sections, true)) {
                    $template->sections()->updateOrCreate(
                        ['section_type' => $type->value],
                        ['is_default_enabled' => false, 'sort_order' => 900],
                    );
                }
            }
        }
    }
}
