<?php
/**
 * Site-wide configuration.
 * Contact details are taken from the current prideholding.com Contact Us page.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
}

const SITE = [
    'name'        => 'Pride Group',
    'legal_name'  => 'Pride Holding',
    'url'         => 'https://www.prideholding.com',
    'description' => 'Pride Group is a non-banking, diverse-interest private network of companies headquartered in Dubai, offering investment management, financial services and software development.',
    // Original logo file — drop the official file here. Never redraw or edit it.
    'logo'        => 'assets/img/pride-logo.png',
    'logo_light'  => 'assets/img/pride-logo-white.png', // optional reversed version for the dark footer
];

const CONTACT = [
    'address'   => 'Suite 604, City Avenue Building, Opposite Deira City Center, Port Saeed Road, Dubai, UAE',
    'po_box'    => 'P.O. Box 30976',
    'phones'    => ['+971 4 2980000', '+971 4 2981100'],
    'email'     => 'info@prideholding.com',
    // Inbox that receives website enquiries.
    'form_to'   => 'info@prideholding.com',
    'form_from' => 'no-reply@prideholding.com',
];

const SOCIAL = [
    'linkedin' => 'https://www.linkedin.com/company/pride-group-dubai',
    'facebook' => 'https://www.facebook.com/PrideGroupDubai/',
    'x'        => 'https://x.com/pride_group',
];

// Enquiry types offered on the contact form.
const ENQUIRY_TYPES = [
    'General enquiry',
    'Affiliates & subsidiaries',
    'Media',
    'Careers',
];
