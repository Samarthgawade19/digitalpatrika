<?php

return [
    'nav' => [
        'dashboard' => 'Dashboard', 'users' => 'Customers', 'invitations' => 'Invitations', 'templates' => 'Templates',
        'plans' => 'Plans', 'coupons' => 'Coupons', 'orders' => 'Orders', 'payments' => 'Payments',
        'media' => 'Music library', 'settings' => 'Settings', 'reports' => 'Reports', 'activity' => 'Activity log',
        'site' => 'View website',
    ],
    'common' => [
        'search' => 'Search', 'search_placeholder' => 'Name, email, mobile…', 'filter' => 'Filter', 'all' => 'All', 'reset' => 'Reset',
        'save' => 'Save', 'create' => 'New', 'edit' => 'Edit', 'delete' => 'Delete', 'view' => 'View', 'back' => 'Back',
        'active' => 'Active', 'inactive' => 'Inactive', 'activate' => 'Activate', 'deactivate' => 'Deactivate',
        'yes' => 'Yes', 'no' => 'No', 'none' => 'No records', 'actions' => 'Actions', 'created' => 'Created',
        'saved' => 'Saved.', 'deleted' => 'Deleted.', 'confirm' => 'Are you sure?', 'status' => 'Status', 'date' => 'Date',
        'name' => 'Name', 'email' => 'Email', 'phone' => 'Mobile', 'plan' => 'Plan', 'amount' => 'Amount', 'total' => 'Total',
        'customer' => 'Customer', 'invitation' => 'Invitation', 'template' => 'Template', 'sort_order' => 'Order',
    ],
    'users' => [
        'title' => 'Customers', 'role' => 'Role', 'joined' => 'Joined', 'last_login' => 'Last login',
        'invitations' => 'Invitations', 'orders' => 'Orders', 'self_deactivate' => 'You cannot deactivate your own account.',
        'activated' => 'Account activated.', 'deactivated' => 'Account deactivated.',
    ],
    'invitations' => [
        'create' => 'New invitation', 'client' => 'Client details', 'client_name' => 'Client name',
        'client_phone' => 'Client mobile (WhatsApp)', 'client_notes' => 'Notes (e.g. agreed price, special requests)',
        'send_client' => 'Send link to client on WhatsApp', 'no_client' => 'No client details',
        'title' => 'Invitations', 'couple' => 'Couple', 'owner' => 'Customer', 'expires' => 'Valid until', 'views' => 'Views',
        'suspend' => 'Suspend', 'unsuspend' => 'Unsuspend', 'reason' => 'Reason', 'suspended' => 'Invitation suspended.',
        'unsuspended' => 'Suspension removed.', 'change_plan' => 'Change plan / validity', 'plan_updated' => 'Plan updated.',
        'open_public' => 'Public page', 'preview' => 'Preview', 'edit_content' => 'Open editor',
    ],
    'templates' => [
        'title' => 'Templates', 'key' => 'Folder (key)', 'premium' => 'Premium', 'usage' => 'Usage',
        'default_palette' => 'Default palette', 'sections' => 'Default sections & order', 'register' => 'Register new template',
        'register_hint' => 'Create the folder (manifest.php + page.blade.php) in resources/views/templates/ and register it here.',
        'no_unregistered' => 'No unregistered template folders.', 'missing_folder' => 'Folder missing',
        'description' => 'Description', 'description_mr' => 'Description (Marathi)', 'name_mr' => 'Name (Marathi)',
    ],
    'plans' => [
        'title' => 'Plans', 'code' => 'Code', 'price' => 'Price (₹)', 'validity_days' => 'Validity (days)', 'validity_hint' => 'Empty = no expiry',
        'max_gallery_images' => 'Max photos', 'max_events' => 'Max events', 'allows_music' => 'Music',
        'allows_video' => 'Video', 'allows_background_video' => 'Cover video', 'allows_premium_templates' => 'Premium templates',
        'removes_branding' => 'Remove branding', 'is_featured' => 'Show as popular', 'in_use' => 'This plan is in use, so it was deactivated instead of deleted.',
    ],
    'coupons' => [
        'title' => 'Coupons', 'code' => 'Code', 'type' => 'Type', 'percent' => 'Percent (%)', 'fixed' => 'Fixed amount (₹)',
        'value' => 'Value', 'max_discount' => 'Max discount (₹)', 'min_order_amount' => 'Min purchase (₹)',
        'plan' => 'Only for plan', 'any_plan' => 'All plans', 'max_redemptions' => 'Total uses limit',
        'max_per_user' => 'Per-customer limit', 'starts_at' => 'Starts', 'ends_at' => 'Ends', 'used' => 'Used',
        'description' => 'Description',
    ],
    'orders' => [
        'title' => 'Orders', 'number' => 'Order no.', 'paid_at' => 'Paid', 'mark_paid' => 'Payment received (offline)',
        'reference' => 'Reference (UPI / receipt no.)', 'method' => 'Method', 'marked_paid' => 'Order recorded as paid.',
        'cancel' => 'Cancel order', 'cancelled' => 'Order cancelled.', 'payments' => 'Payments', 'coupon' => 'Coupon',
        'subtotal' => 'Price', 'discount' => 'Discount',
    ],
    'payments' => [
        'title' => 'Payments', 'provider' => 'Provider', 'provider_order' => 'Provider order', 'provider_payment' => 'Provider payment',
        'failure' => 'Failure reason',
    ],
    'media' => [
        'title' => 'Music library', 'intro' => 'Songs added here can be chosen by every customer. Only add royalty-free / licensed music.',
        'upload' => 'Add song', 'title_field' => 'Title (English)', 'title_mr' => 'Title (Marathi)', 'artist' => 'Artist',
        'added' => 'Song added to the library.', 'used_by' => 'Used by :count invitations',
    ],
    'settings' => [
        'title' => 'Settings', 'support' => 'Contact details', 'support_phone' => 'Support phone', 'support_email' => 'Support email',
        'support_whatsapp' => 'WhatsApp number', 'announcement' => 'Website announcement (optional)', 'payments' => 'Payments',
        'gateway' => 'Payment gateway', 'gateway_ok' => 'Enabled (keys configured)', 'gateway_missing' => 'Disabled — set RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET in .env',
        'mode' => 'Business mode', 'mode_managed' => 'Managed service — customers order on WhatsApp, admin builds the invitation',
        'mode_self_service' => 'Self-service — customers sign up and build their own invitation',
        'mode_hint' => 'To change, set these to true/false in .env and run php artisan config:cache.',
        'webhook_url' => 'Webhook URL', 'secrets_note' => 'Payment keys live only in .env, never in the database.',
    ],
    'reports' => [
        'title' => 'Reports', 'revenue_by_month' => 'Revenue by month', 'invitations_by_month' => 'New invitations by month',
        'template_usage' => 'Template usage', 'plan_mix' => 'Invitations by plan', 'month' => 'Month', 'count' => 'Count',
        'orders' => 'Orders', 'revenue' => 'Revenue',
    ],
    'activity' => [
        'title' => 'Activity log', 'action' => 'Action', 'actor' => 'Who', 'subject' => 'On', 'details' => 'Details', 'ip' => 'IP',
        'system' => 'System',
    ],
];
