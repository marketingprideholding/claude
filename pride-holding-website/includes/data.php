<?php
/**
 * Homepage content. All entries come from the current prideholding.com pages
 * (Our Profile, Leadership, Affiliates & Subsidiaries, Social Responsibility,
 * Corporate Governance, Media Room, Careers, Contact Us).
 * 'verify' => true marks items that still need confirmation before launch.
 */

declare(strict_types=1);

$navigation = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'About Us', 'href' => '#about', 'children' => [
        ['label' => 'Our Profile', 'href' => '#about'],
        ['label' => 'Message from the Chairperson', 'href' => '#leadership'],
        ['label' => 'Chief Executive Officer', 'href' => '#leadership'],
        ['label' => 'Corporate Governance', 'href' => '#responsibility'],
        ['label' => 'Social Responsibility', 'href' => '#responsibility'],
    ]],
    ['label' => 'Affiliates & Subsidiaries', 'href' => '#companies'],
    ['label' => 'Media Room', 'href' => '#news', 'children' => [
        ['label' => 'News & Articles', 'href' => '#news'],
        ['label' => 'Photo Gallery', 'href' => '#news'],
    ]],
    ['label' => 'Careers', 'href' => '#careers'],
];

$facts = [
    ['value' => '1987',   'suffix' => '',  'label' => 'Began as a financial-intermediary investment firm in the UAE'],
    ['value' => '43',     'suffix' => '+', 'label' => 'Countries of presence'],
    ['value' => '5',      'suffix' => '',  'label' => 'Continents'],
    ['value' => '10,000', 'suffix' => '+', 'label' => 'Employees across the group'],
];

$leaders = [
    [
        'role'  => 'Chairperson',
        'name'  => 'Her Excellency Shaikha Moaza Obaid Suhail Al Maktoum',
        'text'  => 'Her Excellency belongs to the Al Maktoum family, the rulers of the United Arab Emirates, and chairs Pride Group.',
        'link'  => 'Message from the Chairperson',
        'photo' => 'assets/img/chairperson.jpg',
    ],
    [
        'role'  => 'Chief Executive Officer',
        'name'  => 'Mr. Aboobacker Mohammed Ali',
        'text'  => 'A Dubai-based entrepreneur and corporate leader, Mr. Aboobacker Mohammed Ali is the Chief Executive Officer of Pride Group.',
        'link'  => 'Read the CEO profile',
        'photo' => 'assets/img/ceo.jpg',
    ],
];

$sectors = [
    'exchange'    => 'Exchanges',
    'tech'        => 'Technology',
    'education'   => 'Education',
    'hospitality' => 'Hospitality & Retail',
    'realestate'  => 'Real Estate',
];

$companies = [
    ['name' => 'Mex Madagascar', 'sector' => 'exchange', 'meta' => 'Exchanges · Madagascar',
     'text' => 'The Mercantile Exchange of Madagascar, a commodities exchange.'],
    ['name' => 'Mex Ukraine', 'sector' => 'exchange', 'meta' => 'Exchanges · Ukraine',
     'text' => 'A commodities futures exchange.'],
    ['name' => 'IMFA – Imperium Financial Academy', 'sector' => 'education', 'meta' => 'Education',
     'text' => 'A globally reputed brand for training in stock markets, forex, bonds, commodities and cryptocurrencies.'],
    ['name' => 'Captain Infotech', 'sector' => 'tech', 'meta' => 'Technology',
     'text' => 'Develops software and trading applications for individuals and institutions.'],
    ['name' => 'KappSoft', 'sector' => 'tech', 'meta' => 'Technology · Est. 2005',
     'text' => 'A trading platform provider in online exchange markets, established in 2005.'],
    ['name' => 'AX1', 'sector' => 'tech', 'meta' => 'Technology',
     'text' => 'Trading platform.', 'verify' => true],
    ['name' => 'Emarald Resorts & Hotels', 'sector' => 'hospitality', 'meta' => 'Hospitality · India',
     'text' => 'Resorts and hotels across India, including the Emarald Silent Valley resort in Kerala.'],
    ['name' => 'Emarald Mall', 'sector' => 'hospitality', 'meta' => 'Retail · Calicut, India',
     'text' => 'A shopping mall in Calicut with over seven floors and more than 100 stores.'],
    ['name' => 'Leader Properties', 'sector' => 'realestate', 'meta' => 'Real Estate · India',
     'text' => 'At the forefront of real estate development in India since 1990.'],
    ['name' => 'D Realtors', 'sector' => 'realestate', 'meta' => 'Real Estate · Dubai',
     'text' => "Dubai's real estate arm of Pride Holding, offering complete real estate solutions to its customers."],
    ['name' => 'Bakkah Gold', 'sector' => 'other', 'meta' => 'Affiliate',
     'text' => '', 'verify' => true],
];

// Order as listed on the current homepage.
$headquarters = [
    'United States of America', 'United Arab Emirates', 'Russia', 'United Kingdom',
    'Indonesia', 'Kuwait', 'South Africa', 'India',
];

$news = [
    ['category' => 'Fintech', 'date' => null, 'title' => 'Pride Fintech at the DIFC Innovation Hub',
     'text' => 'Pride Fintech establishes its presence at the Dubai International Financial Centre Innovation Hub.',
     'image' => 'assets/img/news-difc.jpg'],
    ['category' => 'Exchanges', 'date' => null, 'title' => 'MOU signed to set up a commodity exchange in Sudan'],
    ['category' => 'Exchanges', 'date' => '26 May 2011', 'title' => 'No-objection letter received for the Swaziland commodity futures exchange proposal'],
    ['category' => 'Events', 'date' => null, 'title' => 'Visit from the Nicaraguan presidential secretary'],
];

$offices = [
    ['country' => 'UAE · HQ', 'city' => 'Dubai', 'hq' => true,
     'address' => CONTACT['address'] . '. ' . CONTACT['po_box'],
     'phones' => CONTACT['phones'], 'email' => CONTACT['email']],
    ['country' => 'India', 'city' => 'Mumbai', 'address' => 'Kamala Mill, Lower Parel, Mumbai', 'verify' => 'Full address to verify'],
    ['country' => 'Panama', 'city' => 'Panama City', 'address' => 'Edificio Ocean Business Plaza, Panama City', 'verify' => 'Full address to verify'],
    ['country' => 'UK', 'city' => 'London', 'address' => '', 'verify' => 'Address to supply'],
    ['country' => 'USA', 'city' => 'Rolling Meadows', 'address' => '1600 Golf Road, Suite 1200 pmb-1419, Rolling Meadows, IL 60008',
     'phones' => ['+1 847 934 7111']],
];
