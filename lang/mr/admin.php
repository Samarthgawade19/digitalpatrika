<?php

return [
    'nav' => [
        'dashboard' => 'डॅशबोर्ड', 'users' => 'ग्राहक', 'invitations' => 'निमंत्रणे', 'templates' => 'टेम्पलेट्स',
        'plans' => 'प्लॅन्स', 'coupons' => 'कूपन्स', 'orders' => 'ऑर्डर्स', 'payments' => 'पेमेंट्स',
        'media' => 'संगीत संग्रह', 'settings' => 'सेटिंग्ज', 'reports' => 'अहवाल', 'activity' => 'हालचाल नोंद',
        'site' => 'वेबसाइट पहा',
    ],
    'common' => [
        'search' => 'शोधा', 'search_placeholder' => 'नाव, ईमेल, मोबाईल…', 'filter' => 'फिल्टर', 'all' => 'सर्व', 'reset' => 'रीसेट',
        'save' => 'जतन करा', 'create' => 'नवीन', 'edit' => 'बदला', 'delete' => 'हटवा', 'view' => 'पहा', 'back' => 'मागे',
        'active' => 'सक्रिय', 'inactive' => 'निष्क्रिय', 'activate' => 'सक्रिय करा', 'deactivate' => 'निष्क्रिय करा',
        'yes' => 'होय', 'no' => 'नाही', 'none' => 'नोंद नाही', 'actions' => 'क्रिया', 'created' => 'तयार',
        'saved' => 'जतन झाले.', 'deleted' => 'हटवले.', 'confirm' => 'नक्की?', 'status' => 'स्थिती', 'date' => 'दिनांक',
        'name' => 'नाव', 'email' => 'ईमेल', 'phone' => 'मोबाईल', 'plan' => 'प्लॅन', 'amount' => 'रक्कम', 'total' => 'एकूण',
        'customer' => 'ग्राहक', 'invitation' => 'निमंत्रण', 'template' => 'टेम्पलेट', 'sort_order' => 'क्रम',
    ],
    'users' => [
        'title' => 'ग्राहक', 'role' => 'भूमिका', 'joined' => 'नोंदणी', 'last_login' => 'शेवटचे लॉगिन',
        'invitations' => 'निमंत्रणे', 'orders' => 'ऑर्डर्स', 'self_deactivate' => 'तुम्ही स्वतःचे खाते निष्क्रिय करू शकत नाही.',
        'activated' => 'खाते सक्रिय केले.', 'deactivated' => 'खाते निष्क्रिय केले.',
    ],
    'invitations' => [
        'create' => 'नवीन निमंत्रण', 'client' => 'ग्राहकाची माहिती', 'client_name' => 'ग्राहकाचे नाव',
        'client_phone' => 'ग्राहकाचा मोबाईल (WhatsApp)', 'client_notes' => 'नोंद (उदा. ठरलेली रक्कम, विशेष मागणी)',
        'send_client' => 'ग्राहकाला WhatsApp वर लिंक पाठवा', 'no_client' => 'ग्राहकाची माहिती नाही',
        'title' => 'निमंत्रणे', 'couple' => 'वधू-वर', 'owner' => 'ग्राहक', 'expires' => 'वैधता', 'views' => 'भेटी',
        'suspend' => 'निलंबित करा', 'unsuspend' => 'निलंबन हटवा', 'reason' => 'कारण', 'suspended' => 'निमंत्रण निलंबित केले.',
        'unsuspended' => 'निलंबन हटवले.', 'change_plan' => 'प्लॅन / वैधता बदला', 'plan_updated' => 'प्लॅन बदलला.',
        'open_public' => 'सार्वजनिक पान', 'preview' => 'पूर्वावलोकन', 'edit_content' => 'संपादक उघडा',
    ],
    'templates' => [
        'title' => 'टेम्पलेट्स', 'key' => 'फोल्डर (key)', 'premium' => 'प्रीमियम', 'usage' => 'वापर',
        'default_palette' => 'मूळ रंगसंगती', 'sections' => 'मूळ विभाग व क्रम', 'register' => 'नवीन टेम्पलेट नोंदवा',
        'register_hint' => 'resources/views/templates/ मध्ये फोल्डर (manifest.php + page.blade.php) तयार केल्यानंतर ते इथे नोंदवा.',
        'no_unregistered' => 'नोंद न केलेले टेम्पलेट फोल्डर नाहीत.', 'missing_folder' => 'फोल्डर सापडले नाही',
        'description' => 'वर्णन', 'description_mr' => 'वर्णन (मराठी)', 'name_mr' => 'नाव (मराठी)',
    ],
    'plans' => [
        'title' => 'प्लॅन्स', 'code' => 'कोड', 'price' => 'किंमत (₹)', 'validity_days' => 'वैधता (दिवस)', 'validity_hint' => 'रिकामे = कालमर्यादा नाही',
        'max_gallery_images' => 'जास्तीत जास्त फोटो', 'max_events' => 'जास्तीत जास्त कार्यक्रम', 'allows_music' => 'संगीत',
        'allows_video' => 'व्हिडिओ', 'allows_background_video' => 'मुखपृष्ठ व्हिडिओ', 'allows_premium_templates' => 'प्रीमियम टेम्पलेट्स',
        'removes_branding' => 'ब्रँडिंग काढा', 'is_featured' => 'लोकप्रिय म्हणून दाखवा', 'in_use' => 'हा प्लॅन वापरात आहे; हटवण्याऐवजी निष्क्रिय केला.',
    ],
    'coupons' => [
        'title' => 'कूपन्स', 'code' => 'कोड', 'type' => 'प्रकार', 'percent' => 'टक्के (%)', 'fixed' => 'ठराविक रक्कम (₹)',
        'value' => 'मूल्य', 'max_discount' => 'जास्तीत जास्त सूट (₹)', 'min_order_amount' => 'किमान खरेदी (₹)',
        'plan' => 'फक्त या प्लॅनसाठी', 'any_plan' => 'सर्व प्लॅन्स', 'max_redemptions' => 'एकूण वापर मर्यादा',
        'max_per_user' => 'प्रति ग्राहक मर्यादा', 'starts_at' => 'सुरुवात', 'ends_at' => 'शेवट', 'used' => 'वापरले',
        'description' => 'वर्णन',
    ],
    'orders' => [
        'title' => 'ऑर्डर्स', 'number' => 'ऑर्डर क्र.', 'paid_at' => 'भरले', 'mark_paid' => 'पैसे मिळाले (ऑफलाइन)',
        'reference' => 'संदर्भ (UPI / पावती क्र.)', 'method' => 'पद्धत', 'marked_paid' => 'ऑर्डर भरलेली म्हणून नोंदवली.',
        'cancel' => 'ऑर्डर रद्द करा', 'cancelled' => 'ऑर्डर रद्द केली.', 'payments' => 'पेमेंट्स', 'coupon' => 'कूपन',
        'subtotal' => 'किंमत', 'discount' => 'सूट',
    ],
    'payments' => [
        'title' => 'पेमेंट्स', 'provider' => 'माध्यम', 'provider_order' => 'Provider ऑर्डर', 'provider_payment' => 'Provider पेमेंट',
        'failure' => 'अयशस्वी कारण',
    ],
    'media' => [
        'title' => 'संगीत संग्रह', 'intro' => 'इथे जोडलेली गाणी सर्व ग्राहकांना निवडता येतात. फक्त कॉपीराइट-मुक्त / परवानगी असलेली गाणी जोडा.',
        'upload' => 'गाणे जोडा', 'title_field' => 'शीर्षक (इंग्रजी)', 'title_mr' => 'शीर्षक (मराठी)', 'artist' => 'कलाकार',
        'added' => 'गाणे संग्रहात जोडले.', 'used_by' => ':count निमंत्रणांमध्ये वापर',
    ],
    'settings' => [
        'title' => 'सेटिंग्ज', 'support' => 'संपर्क माहिती', 'support_phone' => 'संपर्क फोन', 'support_email' => 'संपर्क ईमेल',
        'support_whatsapp' => 'WhatsApp क्रमांक', 'announcement' => 'वेबसाइटवरील सूचना (ऐच्छिक)', 'payments' => 'पेमेंट',
        'gateway' => 'पेमेंट गेटवे', 'gateway_ok' => 'सुरू (की कॉन्फिगर केल्या आहेत)', 'gateway_missing' => 'बंद — .env मध्ये RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET टाका',
        'mode' => 'व्यवसाय पद्धत', 'mode_managed' => 'सेवा पद्धत — ग्राहक WhatsApp वर ऑर्डर करतात, निमंत्रण admin बनवतो',
        'mode_self_service' => 'स्व-सेवा पद्धत — ग्राहक स्वतः खाते उघडून निमंत्रण बनवतात',
        'mode_hint' => 'बदलण्यासाठी .env मधील हे पर्याय true/false करा आणि php artisan config:cache चालवा.',
        'webhook_url' => 'Webhook URL', 'secrets_note' => 'पेमेंट की .env मध्येच ठेवल्या जातात, डेटाबेसमध्ये नाही.',
    ],
    'reports' => [
        'title' => 'अहवाल', 'revenue_by_month' => 'महिन्यानुसार उत्पन्न', 'invitations_by_month' => 'महिन्यानुसार नवीन निमंत्रणे',
        'template_usage' => 'टेम्पलेट वापर', 'plan_mix' => 'प्लॅननुसार निमंत्रणे', 'month' => 'महिना', 'count' => 'संख्या',
        'orders' => 'ऑर्डर्स', 'revenue' => 'उत्पन्न',
    ],
    'activity' => [
        'title' => 'हालचाल नोंद', 'action' => 'क्रिया', 'actor' => 'कोणी', 'subject' => 'कशावर', 'details' => 'तपशील', 'ip' => 'IP',
        'system' => 'प्रणाली',
    ],
];
