@php
    $pageTitle = 'Terms & Conditions';
    $toc = [
        'acceptance' => 'Acceptance of these terms',
        'general-information' => 'Information on this website',
        'engagements' => 'Our services and engagements',
        'client-responsibilities' => 'Client responsibilities',
        'fees' => 'Fees and government charges',
        'confidentiality' => 'Confidentiality',
        'intellectual-property' => 'Website content and downloads',
        'acceptable-use' => 'Acceptable use',
        'third-party-links' => 'Third-party links',
        'liability' => 'Limitation of liability',
        'changes' => 'Changes to these terms',
        'governing-law' => 'Governing law',
    ];
@endphp
@extends('frontend.layouts.legal')
@section('title', 'Terms & Conditions | ' . config('company.full_name'))
@section('meta_description', 'The terms that apply to using the ' . config('company.name') . ' website and engaging our consultancy services.')

@section('legal')
    <p class="legal-lead">These terms apply to your use of the {{ config('company.full_name') }} ("{{ config('company.name') }}", "we", "us") website and to enquiries you make through it. Please read them carefully. Our <a href="{{ route('privacy') }}">Privacy Policy</a> explains how we handle your information.</p>

    <h2 id="acceptance">1. Acceptance of these terms</h2>
    <p>By using this website you agree to these terms. If you do not agree, please do not use the website.</p>

    <h2 id="general-information">2. Information on this website</h2>
    <p>The content on this website, including articles, blog posts and Library documents, is general information about accounting, tax, VAT, audit, company affairs and business matters. It is <strong>not professional advice</strong> for your specific situation.</p>
    <p>Laws, rates and regulatory requirements in Bangladesh change often. Do not act on information from this website without getting advice for your circumstances. We try to keep the content accurate and current, but we do not guarantee that it is complete or up to date.</p>

    <h2 id="engagements">3. Our services and engagements</h2>
    <ul>
        <li>Contacting us or requesting a consultation through this website does not by itself create a client relationship.</li>
        <li>A client relationship starts only once we agree the scope of work, fees and timelines in writing, for example in an engagement letter or a service agreement.</li>
        <li>If that written agreement conflicts with these terms, the written agreement applies to the services.</li>
        <li>Consultation availability and response times may vary.</li>
    </ul>

    <h2 id="client-responsibilities">4. Client responsibilities</h2>
    <ul>
        <li>Clients are responsible for giving us information and documents that are accurate, complete and on time. Our work relies on them.</li>
        <li>Returns, statements, filings and other submissions are prepared from the information you provide. The final business decisions, and approval of submissions made in your name, remain yours.</li>
        <li>Delays in receiving information may affect statutory deadlines. We are not responsible for penalties or interest that result from late or inaccurate information provided to us.</li>
        <li>Decisions and timelines of authorities such as the NBR, RJSC, banks or licensing bodies are outside our control. We do not guarantee any particular result from them.</li>
    </ul>

    <h2 id="fees">5. Fees and government charges</h2>
    <p>Our professional fees are agreed in writing before work starts. Unless agreed otherwise, the client pays government fees, registration and licence charges, applicable VAT, stamp duties and any fines or penalties separately.</p>

    <h2 id="confidentiality">6. Confidentiality</h2>
    <p>We keep client information confidential and use it only to deliver the agreed services, except where disclosure is required by law or you instruct us otherwise. See our <a href="{{ route('privacy') }}">Privacy Policy</a> for details.</p>

    <h2 id="intellectual-property">7. Website content and downloads</h2>
    <p>The text, design, logos and documents on this website belong to {{ config('company.name') }} or are used with permission. You may view, download and print content, including Library documents and career circulars, for your personal or internal business use.</p>
    <p>You may not republish, sell or present this content as your own without our written permission. Templates and documents from the Library are provided "as is" and should be adapted to your circumstances with professional advice.</p>

    <h2 id="acceptable-use">8. Acceptable use</h2>
    <p>You agree not to:</p>
    <ul>
        <li>submit false or misleading information, or impersonate anyone, through our forms;</li>
        <li>send spam, malicious code or automated requests to the website;</li>
        <li>try to access parts of the website or its systems that are not meant for you;</li>
        <li>use the website in any way that breaks the law or interferes with its operation.</li>
    </ul>

    <h2 id="third-party-links">9. Third-party links</h2>
    <p>The website may link to other sites, such as government portals or social media. We do not control them and are not responsible for their content or privacy practices.</p>

    <h2 id="liability">10. Limitation of liability</h2>
    <p>To the extent permitted by law, {{ config('company.name') }} is not liable for any loss or damage arising from use of this website or reliance on its general content. We also do not guarantee that the website will always be available or free of errors.</p>
    <p>Our liability for professional services is set out in the engagement letter or agreement for those services.</p>

    <h2 id="changes">11. Changes to these terms</h2>
    <p>We may update these terms from time to time. The "Last updated" date at the top shows when they were last changed. Continuing to use the website means you accept the updated terms.</p>

    <h2 id="governing-law">12. Governing law</h2>
    <p>These terms are governed by the laws of the People's Republic of Bangladesh. Any dispute about them is subject to the jurisdiction of the courts of Dhaka, Bangladesh.</p>
@endsection
