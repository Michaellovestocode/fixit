<?php

/*
|--------------------------------------------------------------------------
| Company details
|--------------------------------------------------------------------------
|
| Values come from .env. Anything left empty is shown on the site as a clearly
| marked [placeholder] and never turned into a link (mailto:, tel:, wa.me...).
|
*/

return [

    // The public brand name.
    'name' => env('SITE_NAME', 'deciphermojoint'),
    'legal_name' => env('SITE_LEGAL_NAME'),

    'tagline' => 'Complete technology solutions, from fixing computers to building digital products and automating businesses.',
    'description' => 'Computer repair and IT support, web design and development, mobile apps, and business automation. Complete technology solutions for individuals, startups and businesses in the United States and worldwide.',

    'contact' => [
        'email' => env('SITE_EMAIL'),
        'phone' => env('SITE_PHONE', '+1 661 600 5915'),
        // International format is supported.
        'whatsapp' => '+1 661 600 5915',
        'address' => env('SITE_ADDRESS', 'Los Angeles, CA, USA'),
        'hours' => 'Open 24/7',
    ],

    'social' => [
        'LinkedIn' => env('SOCIAL_LINKEDIN'),
        'Facebook' => env('SOCIAL_FACEBOOK'),
        'Instagram' => env('SOCIAL_INSTAGRAM'),
        'X' => env('SOCIAL_X'),
    ],

    // Where enquiries from the contact form are delivered.
    'enquiry_to' => env('ENQUIRY_TO_EMAIL', 'admin@deciphermojoint.com'),

];
