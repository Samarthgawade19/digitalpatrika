<?php

/*
 * Public website content (English). Legal pages are a starting template:
 * the business owner must review them before going live.
 */
return [
    'nav' => [
        'templates' => 'Templates', 'pricing' => 'Pricing', 'faq' => 'FAQ', 'about' => 'About', 'contact' => 'Contact',
        'privacy' => 'Privacy policy', 'terms' => 'Terms & conditions', 'refund' => 'Refund policy',
    ],
    'footer_tagline' => 'Beautiful, fast and secure digital invitations for Marathi weddings.',

    'about' => [
        'title' => 'About us',
        'lead' => 'Digital Nimantran is built specially for Marathi weddings.',
        'body' => [
            'The wedding invitation is part of our culture. We give that tradition a modern form — beautiful Devanagari lettering, traditional wording and the whole invitation in one link.',
            'Photos, events, a venue map, music and a countdown to the wedding — all on your relatives’ phones, one tap away on WhatsApp.',
            'Your information stays private: the invitation is visible only to people with the link and never appears on Google without your permission.',
        ],
    ],

    'templates' => [
        'title' => 'Templates',
        'lead' => 'Choose a design that suits your wedding. Every template lets you change the colour palette and section order.',
        'demo' => 'View demo',
        'use' => 'Use this template',
        'demo_banner' => 'This is a sample invitation.',
        'premium' => 'Premium',
    ],

    'pricing' => [
        'title' => 'Pricing',
        'lead' => 'Pay once — no monthly fees. Start free and upgrade only if you need more.',
        'start' => 'Get started',
    ],

    'faq' => [
        'title' => 'Frequently asked questions',
        'items' => [
            ['q' => 'What is a digital invitation?', 'a' => 'All your wedding details — couple, events, venue, photos, music — on one beautiful web page whose link you can send on WhatsApp.'],
            ['q' => 'Do guests need to install an app?', 'a' => 'No. The invitation opens directly in the phone browser.'],
            ['q' => 'How long does it take to create?', 'a' => 'About 10–15 minutes. Everything saves automatically, so you can stop and continue any time.'],
            ['q' => 'Can I make changes after publishing?', 'a' => 'Yes. Changes appear immediately at the same link.'],
            ['q' => 'Will my invitation appear on Google?', 'a' => 'No, not unless you allow it. Only people with the link can see it.'],
            ['q' => 'How do I pay?', 'a' => 'Securely via Razorpay using UPI, debit/credit cards or netbanking.'],
            ['q' => 'What happens when validity ends?', 'a' => 'Guests see an "invitation unavailable" message. Your data is kept and the invitation goes live again once you extend the plan. We email a reminder 7 days before.'],
        ],
    ],

    'contact' => [
        'title' => 'Contact',
        'lead' => 'Need help or have a question? Get in touch.',
        'phone' => 'Phone', 'email' => 'Email', 'whatsapp' => 'Message us on WhatsApp',
        'none' => 'Contact details will be available soon.',
    ],

    'legal_review_note' => 'Last updated: :date',
    'privacy' => [
        'title' => 'Privacy policy',
        'sections' => [
            ['h' => 'What we collect', 'p' => 'Your name, email and (optional) mobile number when you register, and the content, photos, music and video links you add to invitations.'],
            ['h' => 'Guest data', 'p' => 'We do not store guests’ names or IP addresses. Only aggregate visit counts (using a daily-changing anonymous code) are kept.'],
            ['h' => 'How we use it', 'p' => 'Only to show your invitation, process payments and send service messages (such as expiry reminders).'],
            ['h' => 'Payments', 'p' => 'Payments are processed by Razorpay. Card/UPI details are never stored on our servers.'],
            ['h' => 'Deletion', 'p' => 'Contact us to delete your account or invitation.'],
        ],
    ],
    'terms' => [
        'title' => 'Terms & conditions',
        'sections' => [
            ['h' => 'Service', 'p' => 'Creating and publishing digital invitations is an online service. Validity and features of each plan are as listed on the pricing page.'],
            ['h' => 'Your responsibility', 'p' => 'You must have the right to use the photos, music and text you upload. Invitations with objectionable or unlawful content may be suspended.'],
            ['h' => 'Availability', 'p' => 'We aim to keep the service available at all times; brief downtime may occur for maintenance.'],
        ],
    ],
    'refund' => [
        'title' => 'Refund & cancellation policy',
        'sections' => [
            ['h' => 'Refunds', 'p' => 'If a plan could not be activated for technical reasons after payment, you get a full refund. No refund once the plan is active and the invitation has been published.'],
            ['h' => 'Charged twice', 'p' => 'If you were charged twice for one order, the extra amount is returned to the original payment method within 5–7 working days.'],
            ['h' => 'Contact', 'p' => 'For refunds, contact us with your order number.'],
        ],
    ],

    'announcement_close' => 'Close',

    // Sample data for template demos is always Marathi (see lang/mr/site.php).
    'sample' => [],
];
