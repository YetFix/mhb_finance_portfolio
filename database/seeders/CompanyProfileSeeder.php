<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Contact;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Loads the MHBCon company profile into the database.
 * Safe to re-run: services are matched by slug, and existing uploaded images are kept.
 *
 *   php artisan db:seed --class=CompanyProfileSeeder
 */
class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedServices();
        $this->seedAbout();
        $this->seedContact();
    }

    private function seedServices(): void
    {
        foreach ($this->services() as $position => $data) {
            $service = Service::firstOrNew(['slug' => $data['slug']]);

            $service->fill([
                'title' => $data['title'],
                'tagline' => $data['tagline'],
                'features' => implode("\n", $data['features']),
                'focus' => $data['focus'],
                'position' => $position + 1,
            ]);

            $service->save();
        }
    }

    private function seedAbout(): void
    {
        $about = About::first();

        // The About row needs uploaded images, so only update its text if it already exists.
        $about?->update([
            'heading' => config('company.about').' '.config('company.about_more'),
            'mission' => config('company.objective'),
            'vision' => config('company.slogan'),
            'feature_title' => 'Our Commitment',
            'features' => implode("\n", config('company.commitments')),
            'side_heading' => config('company.motto'),
        ]);
    }

    private function seedContact(): void
    {
        $contact = Contact::first() ?? new Contact;

        $contact->fill([
            'address' => config('company.address'),
            'phone' => config('company.phones')[0], // single number: used in a tel: link
            'email' => config('company.email'),
        ])->save();
    }

    private function services(): array
    {
        return [
            [
                'slug' => 'accounting-bookkeeping',
                'title' => 'Accounting & Bookkeeping',
                'tagline' => 'Reliable accounting is the foundation of a successful business.',
                'focus' => 'Our focus: Accurate records • Timely reporting • Better decisions',
                'features' => [
                    'Complete bookkeeping and accounting',
                    'Preparation of financial statements',
                    'Management accounts and MIS reporting',
                    'General ledger and trial balance',
                    'Accounts receivable & payable management',
                    'Bank reconciliation',
                    'Fixed asset accounting',
                    'Payroll accounting',
                    'Financial analysis and reporting',
                    'Accounting system setup and improvement',
                    'Accounting policy and process development',
                ],
            ],
            [
                'slug' => 'tax-consultancy',
                'title' => 'Tax Consultancy',
                'tagline' => 'Navigate taxation with confidence.',
                'focus' => 'Our approach: Compliant • Strategic • Practical',
                'features' => [
                    'Corporate income tax advisory',
                    'Individual income tax advisory',
                    'Tax return preparation',
                    'Tax computation and review',
                    'Tax planning and compliance',
                    'Tax assessment support',
                    'Tax audit assistance',
                    'Tax dispute and correspondence support',
                    'Withholding tax advisory',
                    'Tax documentation and compliance review',
                    'Tax health check',
                ],
            ],
            [
                'slug' => 'vat-consultancy',
                'title' => 'VAT Consultancy',
                'tagline' => 'Helping businesses manage VAT efficiently and compliantly.',
                'focus' => null,
                'features' => [
                    'VAT registration and related support',
                    'VAT return preparation',
                    'VAT compliance review',
                    'VAT documentation and records',
                    'VAT calculation and reconciliation',
                    'VAT advisory',
                    'VAT audit support',
                    'VAT assessment assistance',
                    'VAT process review',
                    'VAT-related correspondence and compliance support',
                ],
            ],
            [
                'slug' => 'rjsc-corporate-secretarial-services',
                'title' => 'RJSC & Corporate Secretarial Services',
                'tagline' => 'Professional support for corporate compliance and governance.',
                'focus' => 'We help you stay compliant, organized and ready for growth.',
                'features' => [
                    'Company incorporation support',
                    'RJSC filing and compliance',
                    'Annual return preparation',
                    'Changes in directors and shareholders',
                    'Share transfer documentation',
                    'Increase/restructuring of share capital',
                    'Change of registered office',
                    'Change of company particulars',
                    'Memorandum & Articles-related support',
                    'Corporate records maintenance',
                    'Board and shareholder documentation',
                    'Corporate secretarial support',
                ],
            ],
            [
                'slug' => 'finance-business-advisory',
                'title' => 'Finance & Business Advisory',
                'tagline' => 'Turn financial information into business intelligence.',
                'focus' => 'Finance with a Purpose. Plan better. Manage smarter. Grow stronger.',
                'features' => [
                    'Financial planning and analysis',
                    'Budgeting and forecasting',
                    'Cash-flow management',
                    'Working capital management',
                    'Financial feasibility studies',
                    'Business plan preparation',
                    'Investment analysis',
                    'Project appraisal',
                    'Cost analysis',
                    'Profitability analysis',
                    'Financial restructuring advisory',
                    'Business performance improvement',
                    'Management reporting',
                    'CFO advisory services',
                ],
            ],
            [
                'slug' => 'audit-assurance',
                'title' => 'Audit & Assurance',
                'tagline' => 'Building confidence through professional financial review.',
                'focus' => 'Our focus: Risk • Control • Compliance • Reliability',
                'features' => [
                    'Statutory audit support',
                    'Financial statement audit',
                    'Internal audit',
                    'Compliance audit',
                    'Operational audit',
                    'Special-purpose audit',
                    'Due diligence support',
                    'Internal control review',
                    'Risk assessment',
                    'Process and control improvement',
                    'Audit preparation and coordination',
                    'Financial reporting review',
                ],
            ],
            [
                'slug' => 'internal-control-risk-advisory',
                'title' => 'Internal Control & Risk Advisory',
                'tagline' => 'Strong controls create stronger businesses.',
                'focus' => null,
                'features' => [
                    'Internal control assessment',
                    'Control design and improvement',
                    'Risk identification and assessment',
                    'Business process review',
                    'SOP development',
                    'Fixed assets and inventory counting',
                    'Fraud risk assessment',
                    'Compliance review',
                    'Internal audit framework',
                    'Risk-based control framework',
                    'Governance and accountability improvement',
                ],
            ],
            [
                'slug' => 'cfo-management-consulting',
                'title' => 'CFO & Management Consulting',
                'tagline' => 'Professional financial leadership when and where you need it.',
                'focus' => null,
                'features' => [
                    'Financial strategy',
                    'Budget and forecast management',
                    'Financial performance monitoring',
                    'Cash-flow planning',
                    'Management reporting',
                    'Board reporting',
                    'KPI development',
                    'Cost optimization',
                    'Investment and financing decisions',
                    'Financial risk management',
                    'Business restructuring',
                    'Strategic financial advisory',
                ],
            ],
            [
                'slug' => 'business-set-up-corporate-support',
                'title' => 'Business Set-up & Corporate Support',
                'tagline' => 'From business idea to sustainable operation.',
                'focus' => null,
                'features' => [
                    'Business formation',
                    'Business structure advisory',
                    'Company registration support',
                    'Business plan development',
                    'Accounting system implementation',
                    'Tax & VAT registration support',
                    'Financial model preparation',
                    'Regulatory compliance',
                    'Business process design',
                    'Ongoing corporate compliance',
                ],
            ],
            [
                'slug' => 'specialized-advisory-services',
                'title' => 'Specialized Advisory Services',
                'tagline' => 'Tailored solutions for complex business needs.',
                'focus' => null,
                'features' => [
                    'Financial due diligence',
                    'Business valuation support',
                    'Feasibility study',
                    'Project finance advisory',
                    'Corporate restructuring',
                    'Cost reduction advisory',
                    'Working capital optimization',
                    'Financial model development',
                    'Investment advisory',
                    'Business performance review',
                    'Accounting & finance policy development',
                    'Regulatory and compliance advisory',
                ],
            ],
        ];
    }
}
