<?php

namespace Database\Seeders;

use App\Enums\FamilySide;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationService;
use Illuminate\Database\Seeder;

/**
 * Demo invitation "nandini-weds-mahendra" for the demo customer.
 * Sample Marathi content lives only here (seed data), never in app logic.
 * Skipped in production.
 */
class DemoInvitationSeeder extends Seeder
{
    public const SLUG = 'nandini-weds-mahendra';

    public function run(InvitationService $service): void
    {
        if (app()->isProduction() || Invitation::withTrashed()->where('slug', self::SLUG)->exists()) {
            return;
        }

        $user = User::where('email', DemoCustomerSeeder::EMAIL)->first();
        $template = Template::where('key', 'paramparik')->first();
        if (! $user || ! $template) {
            return;
        }

        $invitation = $service->create($user, $template, [
            'bride_name' => 'Nandini',
            'groom_name' => 'Mahendra',
            'bride_name_mr' => 'नंदिनी',
            'groom_name_mr' => 'महेंद्र',
        ]);

        $service->update($invitation, [
            'bride_title_mr' => 'चि. सौ. कां.',
            'groom_title_mr' => 'चि.',
            'bride_about_mr' => 'M.Sc. Organic Chemistry',
            'groom_about_mr' => 'Executive Engineer, ONGC',
            'wedding_at' => now()->addMonths(3)->setTime(12, 35),
            'headline_mr' => 'शुभविवाह',
            'tagline_mr' => '।। यांचा शुभ विवाह ।।',
            'introduction_mr' => 'नाती जन्मोजन्मींची, परमेश्वराने ठरवलेली. दोन जीवांच्या प्रेमभरल्या रेशीमगाठीत बांधलेली… हि लगीनघटिका समीप आली.',
            'message_mr' => 'आमच्या आयुष्यातील एका सुंदर पर्वाची सुरुवात होत आहे. या मंगल सोहळ्यास आपण सहकुटुंब उपस्थित राहून वधू-वरास शुभाशीर्वाद द्यावेत ही नम्र विनंती.',
            'shloka_mr' => "प्रथम पुजावा श्री गणपती । धन्य ती भारतीय संस्कृती ।।\nवधू-वरास आशीर्वाद द्यावेत हीच आमची नम्र विनंती ।।",
            'closing_names_mr' => 'समस्त भुजंग व लिंडायत परिवार',
        ]);

        $events = [
            ['title' => 'Haldi', 'title_mr' => 'हळदी समारंभ', 'days' => -1, 'time' => '10:00:00', 'icon' => 'haldi'],
            ['title' => 'Mehendi', 'title_mr' => 'मेहंदी समारंभ', 'days' => -1, 'time' => '17:00:00', 'icon' => 'mehendi'],
            ['title' => 'Wedding', 'title_mr' => 'विवाह सोहळा', 'days' => 0, 'time' => '12:35:00', 'icon' => 'wedding'],
            ['title' => 'Reception', 'title_mr' => 'स्वागत समारंभ', 'days' => 0, 'time' => '19:00:00', 'icon' => 'reception'],
        ];
        foreach ($events as $i => $e) {
            $invitation->events()->create([
                'title' => $e['title'],
                'title_mr' => $e['title_mr'],
                'event_date' => $invitation->wedding_at->copy()->addDays($e['days'])->toDateString(),
                'start_time' => $e['time'],
                'description_mr' => 'आपली उपस्थिती लाभावी ही नम्र विनंती.',
                'icon' => $e['icon'],
                'sort_order' => $i + 1,
            ]);
        }

        $invitation->venue()->create([
            'name' => 'Jay Shankar Festival Lawns',
            'name_mr' => 'जय शंकर फेस्टिवल लॉन्स',
            'address' => 'Jejurkar Mala, Aurangabad Road, Panchavati, Nashik, Maharashtra 422003',
            'address_mr' => 'जेजुरकर मळा, संभाजी नगर रोड, पंचवटी, नाशिक',
            'city' => 'Nashik',
            'latitude' => 20.0193,
            'longitude' => 73.8167,
            'google_maps_url' => 'https://maps.google.com/?q=20.0193,73.8167',
        ]);

        $family = [
            [FamilySide::Bride, 'आजी-आजोबा', 'सौ. मथुराबाई व कै. रतन बुधा लिंडायत', 'यांची नात'],
            [FamilySide::Bride, 'आई-वडील', 'सौ. सुनिता व श्री. श्रावण रतन लिंडायत', 'यांची कन्या'],
            [FamilySide::Groom, 'आजी-आजोबा', 'कै. नामदेव गणपत भुजंग', 'यांचे नातू'],
            [FamilySide::Groom, 'आई-वडील', 'सौ. संजीवनी व श्री. सुधाकर नामदेव भुजंग', 'यांचे चिरंजीव'],
        ];
        foreach ($family as $i => [$side, $relation, $names, $note]) {
            $invitation->familyMembers()->create([
                'side' => $side, 'relation_mr' => $relation, 'names_mr' => $names, 'note_mr' => $note, 'sort_order' => $i + 1,
            ]);
        }

        // Demo uses the Premium plan so it stays live past the (future) wedding date.
        $invitation->plan_id = Plan::where('code', 'premium')->value('id') ?? $invitation->plan_id;
        $invitation->save();

        $service->publish($invitation->fresh(['template', 'plan']));
    }
}
