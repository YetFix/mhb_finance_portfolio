@php
    $pageTitle = 'Privacy Policy';
    $toc = [
        'who-we-are' => 'Who we are',
        'information-we-collect' => 'Information we collect',
        'how-we-use' => 'How we use your information',
        'confidentiality' => 'Professional confidentiality',
        'sharing' => 'When we share information',
        'cookies' => 'Cookies and third-party services',
        'retention' => 'How long we keep information',
        'security' => 'How we protect information',
        'your-rights' => 'Your choices and rights',
        'children' => 'Children',
        'changes' => 'Changes to this policy',
    ];
@endphp
@extends('frontend.layouts.legal')
@section('title', 'Privacy Policy | ' . config('company.full_name'))
@section('meta_description', 'How ' . config('company.name') . ' collects, uses and protects the personal and business information you share with us.')

@section('legal')
    <p class="legal-lead">{{ config('company.full_name') }} ("{{ config('company.name') }}", "we", "us") respects your privacy. Confidentiality is central to the accounting, tax and advisory work we do. This policy explains what information we collect through this website and in the course of our services, how we use it, and the choices you have.</p>

    <h2 id="who-we-are">1. Who we are</h2>
    <p>{{ config('company.name') }} is a business consultancy based at {{ config('company.address') }}, Bangladesh. We provide accounting, tax, VAT, audit, company-affairs and business advisory services. We are responsible for the personal information described in this policy.</p>

    <h2 id="information-we-collect">2. Information we collect</h2>
    <h3>Information you give us</h3>
    <ul>
        <li><strong>Contact and consultation requests:</strong> your name, phone number, address, the service you are interested in and your message, when you use the contact form.</li>
        <li><strong>Newsletter:</strong> your email address, when you subscribe.</li>
        <li><strong>Job applications:</strong> your CV and the details you send us when you apply for a position advertised on our Career page.</li>
        <li><strong>Client engagements:</strong> when you become a client, the business and financial information needed to deliver the service. This may include financial statements, books of account, tax and VAT records, TIN/BIN details, trade licences, company registration (RJSC) documents, payroll information, and the identity documents of owners, directors or employees.</li>
    </ul>
    <h3>Information collected automatically</h3>
    <ul>
        <li>Technical data such as your IP address, browser type, device and the pages you visit, recorded in standard server logs.</li>
        <li>Essential cookies that keep the website working and secure (see section 6).</li>
    </ul>

    <h2 id="how-we-use">3. How we use your information</h2>
    <ul>
        <li>To reply to your enquiry and arrange a consultation.</li>
        <li>To deliver the services you engage us for, including preparing accounts and returns and making filings or submissions on your behalf.</li>
        <li>To send newsletters and business updates you have subscribed to. You can unsubscribe at any time.</li>
        <li>To assess job applications.</li>
        <li>To keep this website secure, prevent misuse and spam, and fix technical problems.</li>
        <li>To meet our legal, regulatory and professional obligations.</li>
    </ul>
    <p>We do not sell your personal information, and we do not use it for advertising profiles.</p>

    <h2 id="confidentiality">4. Professional confidentiality</h2>
    <p>We treat the business and financial information our clients share with us as strictly confidential. Access is limited to the team members working on your engagement. We use that information only to provide the agreed services, unless you instruct us otherwise or the law requires its disclosure.</p>

    <h2 id="sharing">5. When we share information</h2>
    <p>We share information only when it is necessary:</p>
    <ul>
        <li><strong>Government and regulatory authorities</strong>, such as the National Board of Revenue (NBR), the Registrar of Joint Stock Companies and Firms (RJSC) and other licensing bodies, when we file or submit documents on your instruction.</li>
        <li><strong>Service providers</strong> who help us run our business, such as website hosting and email providers, under confidentiality obligations.</li>
        <li><strong>Other professionals</strong> such as lawyers or auditors, only with your consent or as part of your engagement.</li>
        <li><strong>Legal requirements:</strong> when we are required to share information by law, court order or a lawful request from an authority.</li>
    </ul>

    <h2 id="cookies">6. Cookies and third-party services</h2>
    <p>This website uses only essential cookies: a session cookie and a security (CSRF) token that protects our forms. We do not use advertising or tracking cookies.</p>
    <p>Our pages load fonts from Google Fonts, so Google may receive your IP address when you load them. Links to our social media pages, such as Facebook, take you to sites with their own privacy policies.</p>

    <h2 id="retention">7. How long we keep information</h2>
    <ul>
        <li>Website enquiries: for as long as needed to respond and follow up, and then for a reasonable period for our records.</li>
        <li>Newsletter emails: until you unsubscribe.</li>
        <li>Job applications: for the recruitment process and a limited period afterwards, unless you ask us to delete them sooner.</li>
        <li>Client records: for as long as required by applicable tax, company and professional record-keeping rules in Bangladesh.</li>
    </ul>

    <h2 id="security">8. How we protect information</h2>
    <p>We use reasonable technical and organisational safeguards to protect information against loss, misuse and unauthorised access. These include access controls, secure handling of documents, and protection of our systems and forms. No method of transmission over the internet is completely secure, so please avoid sending highly sensitive documents through the website contact form. Ask us for a secure way to share them instead.</p>

    <h2 id="your-rights">9. Your choices and rights</h2>
    <p>You may ask us to:</p>
    <ul>
        <li>tell you what personal information we hold about you;</li>
        <li>correct information that is inaccurate or incomplete;</li>
        <li>delete your information, where we are not required to keep it by law or for an active engagement;</li>
        <li>stop sending you newsletters.</li>
    </ul>
    <p>To make a request, contact us using the details below. We may need to verify your identity before acting on it.</p>

    <h2 id="children">10. Children</h2>
    <p>Our website and services are intended for businesses and adults. We do not knowingly collect personal information from children.</p>

    <h2 id="changes">11. Changes to this policy</h2>
    <p>We may update this policy from time to time. The "Last updated" date at the top shows when it was last changed. Continuing to use the website after an update means you accept the revised policy.</p>
@endsection
