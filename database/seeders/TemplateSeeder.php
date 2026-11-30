<?php

namespace Database\Seeders;

use App\Enums\SectionType;
use App\Models\Template;
use Illuminate\Database\Seeder;

/**
 * Launch templates (3 originals + 10 added later). `key` maps to resources/views/templates/{key}.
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
            [
                'key' => 'mangal',
                'name' => 'Mangal (Marigold)',
                'name_mr' => 'मंगल',
                'description' => 'Festive saffron and marigold design with toran, garlands and banana leaves.',
                'description_mr' => 'केशरी झेंडूच्या माळा, तोरण व केळीची पाने — मंगलमय सणासुदीचा थाट.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 4,
                'sections' => [SectionType::Hero, SectionType::Couple, SectionType::Introduction, SectionType::Countdown, SectionType::Events, SectionType::Venue, SectionType::Map, SectionType::Gallery, SectionType::Family, SectionType::Message, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'kamal',
                'name' => 'Kamal (Lotus)',
                'name_mr' => 'कमळ',
                'description' => 'Soft pastel lotus-pond design in blush pink and mint.',
                'description_mr' => 'नाजूक कमळ-तळे — गुलाबी व पुदिना रंगांची हळुवार रचना.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 5,
                'sections' => [SectionType::Hero, SectionType::Message, SectionType::Couple, SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Gallery, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'paithani',
                'name' => 'Paithani (Silk)',
                'name_mr' => 'पैठणी',
                'description' => 'Rich Paithani silk look: deep purple and green with zari border and peacock motif.',
                'description_mr' => 'पैठणीचा थाट — जांभळा-हिरवा रेशमी रंग, जरीचा काठ आणि मोराचे नक्षीकाम.',
                'default_theme' => [],
                'is_premium' => true,
                'sort_order' => 6,
                'sections' => [SectionType::Hero, SectionType::Introduction, SectionType::Couple, SectionType::Family, SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Venue, SectionType::Map, SectionType::Gallery, SectionType::Message, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'chandani',
                'name' => 'Chandani (Starlight)',
                'name_mr' => 'चांदणी',
                'description' => 'Night-sky design in midnight blue and silver with moon and twinkling stars.',
                'description_mr' => 'चांदण्यांची रात्र — गडद निळा आकाश, चंद्र व लुकलुकणाऱ्या चांदण्या.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 7,
                'sections' => [SectionType::Hero, SectionType::Message, SectionType::Couple, SectionType::Countdown, SectionType::WeddingDate, SectionType::Events, SectionType::Gallery, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'phulora',
                'name' => 'Phulora (Floral)',
                'name_mr' => 'फुलोरा',
                'description' => 'Fresh white design with large botanical flowers and leaves.',
                'description_mr' => 'फुलांचा बहर — पांढऱ्या पार्श्वभूमीवर मोठी फुले व पानांची सजावट.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 8,
                'sections' => [SectionType::Hero, SectionType::Couple, SectionType::Message, SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Gallery, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'suvarna',
                'name' => 'Suvarna (Gold Deco)',
                'name_mr' => 'सुवर्ण',
                'description' => 'Luxurious black and gold art-deco design.',
                'description_mr' => 'सुवर्ण वैभव — काळा व सोनेरी आर्ट-डेको शैलीतील आलिशान रचना.',
                'default_theme' => [],
                'is_premium' => true,
                'sort_order' => 9,
                'sections' => [SectionType::Hero, SectionType::Introduction, SectionType::Couple, SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Gallery, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Message, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'kokan',
                'name' => 'Kokan (Coastal)',
                'name_mr' => 'कोकण',
                'description' => 'Konkan coast theme with coconut palms, sea waves, teal and sand.',
                'description_mr' => 'कोकणचा किनारा — नारळाची झाडे, लाटा, निळसर-हिरवा व वाळूचा रंग.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 10,
                'sections' => [SectionType::Hero, SectionType::Message, SectionType::Couple, SectionType::Countdown, SectionType::Events, SectionType::Venue, SectionType::Map, SectionType::Gallery, SectionType::Family, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'rangoli',
                'name' => 'Rangoli (Festive)',
                'name_mr' => 'रांगोळी',
                'description' => 'Vibrant, joyful design with colourful rangoli mandalas.',
                'description_mr' => 'रंगीबेरंगी रांगोळी — आनंदी, उत्साही व रंगतदार रचना.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 11,
                'sections' => [SectionType::Hero, SectionType::Couple, SectionType::Introduction, SectionType::Countdown, SectionType::Events, SectionType::Gallery, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Message, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'samai',
                'name' => 'Samai (Lamp Glow)',
                'name_mr' => 'समई',
                'description' => 'Warm candle-lit design with brass samai lamps and glowing diyas.',
                'description_mr' => 'समईचा मंद प्रकाश — पितळी समई, पणत्या व उबदार सोनेरी झळाळी.',
                'default_theme' => [],
                'is_premium' => true,
                'sort_order' => 12,
                'sections' => [SectionType::Hero, SectionType::Introduction, SectionType::Couple, SectionType::WeddingDate, SectionType::Countdown, SectionType::Events, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Gallery, SectionType::Message, SectionType::Music, SectionType::Footer],
            ],
            [
                'key' => 'shubhra',
                'name' => 'Shubhra (Minimal)',
                'name_mr' => 'शुभ्र',
                'description' => 'Clean, editorial minimal design with big typography and photos.',
                'description_mr' => 'शुभ्र व साधी — मोठी अक्षरे आणि फोटोंना महत्त्व देणारी आधुनिक मांडणी.',
                'default_theme' => [],
                'is_premium' => false,
                'sort_order' => 13,
                'sections' => [SectionType::Hero, SectionType::Couple, SectionType::Message, SectionType::WeddingDate, SectionType::Countdown, SectionType::Gallery, SectionType::Events, SectionType::Venue, SectionType::Map, SectionType::Family, SectionType::Music, SectionType::Footer],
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
