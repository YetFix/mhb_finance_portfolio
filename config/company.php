<?php

/*
|--------------------------------------------------------------------------
| Company profile
|--------------------------------------------------------------------------
| Static marketing content from the MHBCon company profile. Content that the
| client edits often (services, about heading, blogs…) lives in the database
| and is managed from /admin; everything else is kept here in one place.
*/

return [
    'name' => 'MHBCon',
    'full_name' => 'MHBCon – Business Consultancy',
    'tagline' => 'Professional Solutions for Sustainable Business Growth',
    'slogan' => 'Empowering Businesses. Enabling Growth. Creating Value.',
    'motto' => 'Your Business. Our Expertise. Shared Success.',
    'service_line' => 'Accounting • Auditing • Finance • Tax • VAT • Company Affairs • Business Advisory',

    'about' => 'MHBCon – Business Consultancy provides professional, practical and result-oriented business advisory services to companies, entrepreneurs and organizations.',
    'about_more' => 'We combine accounting expertise, financial insight, taxation knowledge, regulatory understanding and business advisory experience to help clients maintain compliance, improve financial performance and make better business decisions.',
    'objective' => 'To turn complex financial and regulatory matters into clear, practical business solutions.',

    'phones' => ['01719336566', '01952018340'],
    // WhatsApp number, digits only with country code. Leave empty to hide the WhatsApp buttons.
    'whatsapp' => '8801719336566',
    'whatsapp_text' => 'Hello MHBCon, I would like a free consultation.',
    'email' => 'business@mhbcon.com',
    'address' => '150 Motijheel C/A, Nahar Mansion (1st Floor), Suite # B3, Dhaka-1000',
    // Shown as "Last updated" on the Terms and Privacy pages; change when either text changes.
    'legal_updated' => '15 December 2026',

    'hours' => 'Sun–Thu, 9:00am–6:00pm',

    // Machine-readable copies of the address and hours above, for Google (structured data).
    'address_parts' => [
        'street' => '150 Motijheel C/A, Nahar Mansion (1st Floor), Suite # B3',
        'locality' => 'Dhaka',
        'postal_code' => '1000',
        'country' => 'BD',
    ],
    'opening_hours' => [
        'days' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
        'opens' => '09:00',
        'closes' => '18:00',
    ],

    // Social profile URLs. Empty ones are hidden; fill in when the client supplies them.
    'socials' => [
        'linkedin' => '',
        'facebook' => '',
        'youtube' => '',
        'x' => '',
    ],

    'ceo' => [
        'name' => 'Md. Mozammel Hoque, ACA',
        'title' => 'Chartered Accountant',
        'role' => 'CEO',
        // The CEO's direct address. General enquiries go to `email` above.
        'email' => 'mozammel@mhbcon.com',
    ],

    'why' => [
        ['title' => 'Professional Expertise', 'icon' => 'ri-award-line', 'text' => 'We bring strong technical knowledge and practical business understanding to every assignment.'],
        ['title' => 'Integrated Solutions', 'icon' => 'ri-stack-line', 'text' => 'Accounting, Auditing, Finance, Tax, VAT, Company Affairs and Corporate Compliance under one professional platform.'],
        ['title' => 'Practical Approach', 'icon' => 'ri-focus-3-line', 'text' => 'Our recommendations are designed to be implementable, measurable and business-focused.'],
        ['title' => 'Confidentiality', 'icon' => 'ri-shield-keyhole-line', 'text' => 'We treat client information and business data with the highest level of professional confidentiality.'],
        ['title' => 'Client-Centric Service', 'icon' => 'ri-user-heart-line', 'text' => "Every business is different. We tailor our solutions to the client's specific requirements."],
        ['title' => 'Long-Term Partnership', 'icon' => 'ri-hand-heart-line', 'text' => 'We aim to become more than a consultant—we strive to be a trusted business partner.'],
    ],

    'philosophy' => [
        ['title' => 'Listen', 'icon' => 'ri-chat-3-line', 'text' => 'We start by hearing your goals, concerns and context.'],
        ['title' => 'Understand', 'icon' => 'ri-search-eye-line', 'text' => 'We study your business, records and regulatory position.'],
        ['title' => 'Analyze', 'icon' => 'ri-bar-chart-box-line', 'text' => 'We identify the issues, risks and opportunities.'],
        ['title' => 'Advise', 'icon' => 'ri-lightbulb-flash-line', 'text' => 'We recommend practical, compliant solutions.'],
        ['title' => 'Implement', 'icon' => 'ri-settings-4-line', 'text' => 'We help put the solution in place, on time.'],
        ['title' => 'Improve', 'icon' => 'ri-line-chart-line', 'text' => 'We review results and refine for lasting growth.'],
    ],
    'philosophy_text' => [
        'We believe professional consultancy should not end with a report.',
        'Our goal is to help clients understand the issue, choose the right solution and implement it timely and effectively.',
    ],

    'audiences' => [
        ['title' => 'Start-ups & Entrepreneurs', 'icon' => 'start-up-2.svg', 'text' => 'Build the right financial and compliance foundation from the beginning.'],
        ['title' => 'SMEs & Growing Businesses', 'icon' => 'shopping-store-2.svg', 'text' => 'Strengthen accounting, finance, tax and internal controls.'],
        ['title' => 'Corporate Organizations', 'icon' => 'real-estate-2.svg', 'text' => 'Improve financial reporting, compliance, governance and performance.'],
        ['title' => 'Investors & Business Owners', 'icon' => 'technology-2.svg', 'text' => 'Obtain meaningful financial information for better decisions.'],
        ['title' => 'Projects & New Ventures', 'icon' => 'manufacturing-2.svg', 'text' => 'Evaluate feasibility, funding requirements and financial viability.'],
    ],

    'commitment_values' => 'Accuracy. Integrity. Professionalism. Value.',
    'commitment_text' => 'At MHBCon, we believe that good consultancy should create measurable value.',
    'commitments' => [
        'Professional Service',
        'Reliable Advice',
        'Timely Support',
        'Regulatory Compliance',
        'Practical Solutions',
        'Sustainable Business Value',
    ],

    // Blog categories: stored value => label. Used by the admin form and the website badges.
    'blog_categories' => [
        'accounting' => 'Accounting',
        'tax' => 'Tax',
        'vat' => 'VAT',
        'audit' => 'Audit',
        'finance' => 'Finance',
        'business' => 'Business',
        'company affairs' => 'Company affairs',
        'regulatory' => 'Regulatory updates',
        'career' => 'Career',
        'news' => 'News',
    ],

    // Library document categories.
    'library_categories' => ['General', 'Accounting', 'Tax', 'VAT', 'Audit', 'Finance', 'Company affairs'],
];
