<?php

namespace Database\Seeders;

use App\Enums\CampaignStatus;
use App\Enums\TempleStatus;
use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\ContentPage;
use App\Models\DonationCategory;
use App\Models\DonorProfile;
use App\Models\Setting;
use App\Models\Temple;
use App\Models\TempleImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('SampleDevelopmentSeeder skipped outside local/testing environments.');

            return;
        }

        $adminPassword = env('DEV_SAMPLE_ADMIN_PASSWORD', 'ChangeMeLocalOnly!2026');
        $donorPassword = env('DEV_SAMPLE_DONOR_PASSWORD', 'DevoteeLocal!2026');

        $staffUsers = [
            ['name' => 'Platform Super Admin (Sample)', 'email' => 'superadmin@aalayasankalpa.local', 'role' => UserRole::SuperAdmin],
            ['name' => 'Content Manager (Sample)', 'email' => 'content@aalayasankalpa.local', 'role' => UserRole::ContentManager],
            ['name' => 'Donation Operator (Sample)', 'email' => 'operator@aalayasankalpa.local', 'role' => UserRole::DonationOperator],
            ['name' => 'Finance Reviewer (Sample)', 'email' => 'finance@aalayasankalpa.local', 'role' => UserRole::FinanceReviewer],
            ['name' => 'Support Agent (Sample)', 'email' => 'support@aalayasankalpa.local', 'role' => UserRole::SupportAgent],
        ];

        $adminId = null;
        foreach ($staffUsers as $staff) {
            $user = User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => Hash::make($adminPassword),
                    'role' => $staff['role'],
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'preferred_locale' => 'en',
                ]
            );
            $adminId ??= $user->id;
        }

        $donor = User::updateOrCreate(
            ['email' => 'devotee@aalayasankalpa.local'],
            [
                'name' => 'Karthik Subramanian (Sample Donor)',
                'password' => Hash::make($donorPassword),
                'role' => UserRole::Donor,
                'email_verified_at' => now(),
                'is_active' => true,
                'preferred_locale' => 'en',
            ]
        );

        DonorProfile::updateOrCreate(
            ['user_id' => $donor->id],
            [
                'legal_name' => 'Karthik Subramanian',
                'phone' => '+91 98400 00001',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'is_anonymous_by_default' => true,
                'marketing_opt_in' => false,
            ]
        );

        $categories = [
            [
                'name' => 'General Temple Seva',
                'name_ta' => 'பொது திருக்கோயில் சேவை',
                'slug' => 'general-temple-seva',
                'description' => 'Unrestricted support for daily temple upkeep, lighting, and sanctuary care.',
                'description_ta' => 'தினசரி கோயில் பராமரிப்பு, தீப வழிபாடு மற்றும் சந்நிதி சேவைகளுக்கான பொது நன்கொடை.',
                'icon' => 'temple',
                'is_restricted' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Annadanam & Food Seva',
                'name_ta' => 'அன்னதான சேவை',
                'slug' => 'annadanam-food-seva',
                'description' => 'Earmarked contributions for freshly prepared meals served to visiting devotees.',
                'description_ta' => 'கோயிலுக்கு வரும் பக்தர்களுக்கு அன்னதானம் வழங்குவதற்கான பிரத்யேக நன்கொடை.',
                'icon' => 'bowl',
                'is_restricted' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pooja & Archana Sponsorship',
                'name_ta' => 'பூஜை மற்றும் அர்ச்சனை சேவை',
                'slug' => 'pooja-archana',
                'description' => 'Sponsor traditional daily or special occasion archana and abhishekam rituals.',
                'description_ta' => 'பாரம்பரிய தினசரி அல்லது விசேஷ அர்ச்சனை மற்றும் அபிஷேக வழிபாடுகளுக்கான சேவை.',
                'icon' => 'diya',
                'is_restricted' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Festival & Utsavam',
                'name_ta' => 'திருவிழா மற்றும் உற்சவம்',
                'slug' => 'festival-utsavam',
                'description' => 'Support annual brahmotsavam, deepam, and sacred community festival arrangements.',
                'description_ta' => 'வருடாந்திர பிரம்மோற்சவம், கார்த்திகை தீபம் மற்றும் திருவிழா ஏற்பாடுகளுக்கான நன்கொடை.',
                'icon' => 'bell',
                'is_restricted' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Temple Renovation & Preservation',
                'name_ta' => 'திருப்பணி மற்றும் கோயில் புனரமைப்பு',
                'slug' => 'renovation-preservation',
                'description' => 'Dedicated funds for stone mandapam restoration, gopuram care, and heritage preservation.',
                'description_ta' => 'கல் மண்டபம், கோபுரம் மற்றும் பாரம்பரிய திருப்பணி புனரமைப்புக்கான நிதி.',
                'icon' => 'gopuram',
                'is_restricted' => true,
                'sort_order' => 5,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = DonationCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['status' => 'active'])
            );
        }

        $temples = [
            [
                'name' => 'Sri Vaidyanathar Heritage Shrine (Sample)',
                'name_ta' => 'ஸ்ரீ வைத்தியநாதர் பாரம்பரிய திருக்கோயில் (மாதிரி)',
                'slug' => 'sri-vaidyanathar-heritage-shrine-sample',
                'deity' => 'Lord Shiva',
                'deity_ta' => 'சிவபெருமான்',
                'state' => 'Tamil Nadu',
                'district' => 'Thanjavur',
                'address' => 'Sample Temple Street, Thanjavur, Tamil Nadu 613001',
                'timings' => '06:00 AM – 12:30 PM, 04:30 PM – 08:30 PM IST',
                'ritual_schedule' => [
                    ['time' => '06:30', 'name' => 'Ushakala Pooja', 'timezone' => 'Asia/Kolkata'],
                    ['time' => '11:30', 'name' => 'Uchikala Abhishekam', 'timezone' => 'Asia/Kolkata'],
                    ['time' => '18:30', 'name' => 'Pradosha / Sayarakshai Pooja', 'timezone' => 'Asia/Kolkata'],
                ],
                'short_description' => 'A sample heritage Chola-style stone temple record demonstrating verified shrine metadata, daily rituals, and transparent renovation support.',
                'short_description_ta' => 'சோழர் கால கட்டடக்கலை மரபைக் கொண்ட மாதிரி திருக்கோயில் பதிவு; தினசரி பூஜைகள் மற்றும் திருப்பணி விவரங்கள்.',
                'history' => 'This is fictional development sample data created to demonstrate temple history, verified timings, and structured donation governance before real temple onboarding.',
                'history_ta' => 'இது உள்ளூர் மேம்பாடு மற்றும் சோதனைக்காக உருவாக்கப்பட்ட மாதிரி கோயில் வரலாற்றுத் தகவல்.',
                'contact_email' => 'info@aalayasankalpa.example',
                'is_verified' => true,
                'is_featured' => true,
                'status' => TempleStatus::Published,
            ],
            [
                'name' => 'Sri Lakshmi Narayana Mandapam (Sample)',
                'name_ta' => 'ஸ்ரீ லட்சுமி நாராயண மண்டபம் (மாதிரி)',
                'slug' => 'sri-lakshmi-narayana-mandapam-sample',
                'deity' => 'Lord Vishnu',
                'deity_ta' => 'திருமால்',
                'state' => 'Tamil Nadu',
                'district' => 'Kanchipuram',
                'address' => 'Sample Agraharam Road, Kanchipuram, Tamil Nadu 631501',
                'timings' => '06:30 AM – 12:00 PM, 05:00 PM – 08:30 PM IST',
                'ritual_schedule' => [
                    ['time' => '07:00', 'name' => 'Suprabhatam & Thirumanjanam', 'timezone' => 'Asia/Kolkata'],
                    ['time' => '12:00', 'name' => 'Annadanam Prasadam', 'timezone' => 'Asia/Kolkata'],
                    ['time' => '19:00', 'name' => 'Sahasranama Archana', 'timezone' => 'Asia/Kolkata'],
                ],
                'short_description' => 'Sample Vaishnava shrine record highlighting daily Annadanam prasadam and festival sponsorship workflows.',
                'short_description_ta' => 'தினசரி அன்னதான பிரசாதம் மற்றும் உற்சவ சேவைகளுக்கான மாதிரி வைணவ திருக்கோயில் பதிவு.',
                'history' => 'Fictional sample shrine record for testing temple directory search, filtering, and campaign linkage.',
                'is_verified' => true,
                'is_featured' => true,
                'status' => TempleStatus::Published,
            ],
            [
                'name' => 'Sri Subramanya Swamy Hill Shrine (Sample)',
                'name_ta' => 'ஸ்ரீ சுப்பிரமணிய சுவாமி மலைக்கோயில் (மாதிரி)',
                'slug' => 'sri-subramanya-hill-shrine-sample',
                'deity' => 'Lord Murugan',
                'deity_ta' => 'முருகப்பெருமான்',
                'state' => 'Tamil Nadu',
                'district' => 'Madurai',
                'address' => 'Sample Hill Path, Madurai, Tamil Nadu 625001',
                'timings' => '05:30 AM – 01:00 PM, 04:00 PM – 09:00 PM IST',
                'ritual_schedule' => [
                    ['time' => '06:00', 'name' => 'Viswaroopa Darshan', 'timezone' => 'Asia/Kolkata'],
                    ['time' => '18:00', 'name' => 'Deeparadhana', 'timezone' => 'Asia/Kolkata'],
                ],
                'short_description' => 'Sample hilltop temple record supporting lamp-lighting sevas, pilgrim annadanam, and step-pathway upkeep.',
                'short_description_ta' => 'தீப வழிபாடு, பக்தர்கள் அன்னதானம் மற்றும் மலைப்பாதை பராமரிப்புக்கான மாதிரி திருக்கோயில்.',
                'history' => 'Fictional sample shrine record for development and QA verification.',
                'is_verified' => true,
                'is_featured' => true,
                'status' => TempleStatus::Published,
            ],
        ];

        $templeModels = [];
        foreach ($temples as $index => $tData) {
            $temple = Temple::updateOrCreate(
                ['slug' => $tData['slug']],
                array_merge($tData, ['created_by' => $adminId, 'updated_by' => $adminId])
            );
            $templeModels[] = $temple;

            TempleImage::updateOrCreate(
                ['temple_id' => $temple->id, 'sort_order' => 1],
                [
                    'file_path' => '/images/samples/temple-'.($index + 1).'.svg',
                    'alt_text' => $temple->name.' architectural illustration',
                    'alt_text_ta' => $temple->name_ta.' கட்டடக்கலை வரைபடம்',
                    'caption' => 'Sample architectural illustration (replace with licensed temple photography)',
                    'is_primary' => true,
                    'status' => 'published',
                ]
            );
        }

        $campaigns = [
            [
                'temple_id' => $templeModels[0]->id,
                'category_id' => $categoryModels['renovation-preservation']->id,
                'title' => 'Gopuram & Stone Mandapam Restoration (Sample)',
                'title_ta' => 'கோபுரம் மற்றும் கல் மண்டப திருப்பணி (மாதிரி)',
                'slug' => 'gopuram-stone-mandapam-restoration-sample',
                'description' => 'Support structural conservation, lime-mortar detailing, and rain-drainage protection for the outer stone mandapam.',
                'description_ta' => 'வெளி கல் மண்டபம் மற்றும் கோபுரப் பாதுகாப்பு திருப்பணிக்கான மாதிரி நிதி திரட்டல் திட்டம்.',
                'impact_details' => 'All contributions are earmarked for verified restoration materials and traditional sthapathi labor under trust audit.',
                'goal_amount_paise' => 150000000, // ₹15,00,000
                'min_amount_paise' => 10100,
                'max_amount_paise' => 50000000,
                'suggested_amounts' => [501, 1001, 2501, 5001, 11000],
                'starts_at' => now()->subDays(15),
                'ends_at' => now()->addMonths(4),
                'is_featured' => true,
                'is_restricted' => true,
                'status' => CampaignStatus::Open,
            ],
            [
                'temple_id' => $templeModels[1]->id,
                'category_id' => $categoryModels['annadanam-food-seva']->id,
                'title' => 'Nitya Annadanam Seva for Visiting Devotees (Sample)',
                'title_ta' => 'பக்தர்களுக்கான நித்ய அன்னதான சேவை (மாதிரி)',
                'slug' => 'nitya-annadanam-seva-sample',
                'description' => 'Provide wholesome noon meals prepared in the temple madapalli for pilgrims and elders.',
                'description_ta' => 'கோயிலுக்கு வரும் பக்தர்கள் மற்றும் முதியோருக்கு மதிய அன்னதானம் வழங்கும் சேவை.',
                'impact_details' => 'Funds are restricted to grains, vegetables, fuel, and kitchen hygiene for daily Annadanam.',
                'goal_amount_paise' => 50000000,
                'min_amount_paise' => 5100,
                'max_amount_paise' => 25000000,
                'suggested_amounts' => [251, 501, 1001, 2501, 5001],
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->addMonths(6),
                'is_featured' => true,
                'is_restricted' => true,
                'status' => CampaignStatus::Open,
            ],
            [
                'temple_id' => $templeModels[2]->id,
                'category_id' => $categoryModels['pooja-archana']->id,
                'title' => 'Karthigai Deepam & Evening Lamp Seva (Sample)',
                'title_ta' => 'கார்த்திகை தீபம் மற்றும் மாலை விளக்கு சேவை (மாதிரி)',
                'slug' => 'karthigai-deepam-lamp-seva-sample',
                'description' => 'Sponsor pure sesame oil, cotton wicks, and brass lamp maintenance for daily sandhya deeparadhana.',
                'description_ta' => 'தினசரி சந்தியா தீபாராதனைக்கான நல்லெண்ணெய் மற்றும் தீப வழிபாட்டு சேவை.',
                'impact_details' => 'Restricted to temple deepam oil, wicks, and sanctum lighting supplies.',
                'goal_amount_paise' => 25000000,
                'min_amount_paise' => 10100,
                'max_amount_paise' => 10000000,
                'suggested_amounts' => [151, 501, 1001, 2100],
                'starts_at' => now()->subDays(5),
                'ends_at' => now()->addMonths(2),
                'is_featured' => true,
                'is_restricted' => true,
                'status' => CampaignStatus::Open,
            ],
        ];

        foreach ($campaigns as $cData) {
            Campaign::updateOrCreate(
                ['slug' => $cData['slug']],
                array_merge($cData, ['created_by' => $adminId, 'updated_by' => $adminId])
            );
        }

        $pages = [
            [
                'slug' => 'about',
                'title' => 'About Cambodia',
                'title_ta' => 'ஆலய சங்கல்பம் பற்றி',
                'body' => "Cambodia is a transparent digital temple stewardship and donation platform built to help devotees discover heritage shrines, understand daily rituals, and contribute with confidence.\n\nAll receiving trust details, bank reconciliation, and tax-exemption eligibility are managed and verified by authorized trust administrators.",
                'body_ta' => "ஆலய சங்கல்பம் என்பது பக்தர்கள் பாரம்பரிய திருக்கோயில்களை அறிந்து, நித்ய வழிபாடுகள் மற்றும் திருப்பணிகளுக்கு நம்பிக்கையுடன் நன்கொடை அளிக்க உதவும் வெளிப்படையான தளமாகும்.",
                'meta_description' => 'Learn about Cambodia, our temple stewardship mission, and transparent donation governance.',
            ],
            [
                'slug' => 'transparency',
                'title' => 'Transparency & Fund Utilization',
                'title_ta' => 'வெளிப்படைத்தன்மை மற்றும் நிதி பயன்பாடு',
                'body' => "Every contribution is recorded with a unique order reference, verified server-side via payment gateway webhooks before confirmation, and issued an immutable receipt number.\n\nGeneral donations support core upkeep, while earmarked campaigns (Annadanam, Pooja, Renovation) are tracked separately in financial reconciliation reports.",
                'body_ta' => "ஒவ்வொரு நன்கொடையும் தனிப்பட்ட குறிப்பு எண்ணுடன் பதிவு செய்யப்பட்டு, கட்டணச் சரிபார்ப்பிற்குப் பிறகே ரசீது வழங்கப்படுகிறது.",
                'meta_description' => 'How temple donations are verified, reconciled, and allocated transparently.',
            ],
            [
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'title_ta' => 'அடிக்கடி கேட்கப்படும் கேள்விகள்',
                'body' => "1. When is my donation receipt issued?\nReceipts are generated automatically after our server receives cryptographic confirmation from the payment gateway.\n\n2. Can I donate anonymously?\nYes. You can choose to hide your name from any public donor displays while keeping required legal receipt details private in our accounting records.\n\n3. What if my payment shows Pending?\nBank or UPI settlements can take a few minutes. You can safely check or retry from your Donor Dashboard without being double-charged.",
                'body_ta' => "1. நன்கொடை ரசீது எப்போது வழங்கப்படும்?\nகட்டண நுழைவாயில் மூலம் சேவையகத்தில் உறுதிப்படுத்தப்பட்ட உடனேயே ரசீது உருவாக்கப்படும்.",
                'meta_description' => 'Answers to common questions about temple donations, receipts, pending payments, and privacy.',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'title_ta' => 'தனியுரிமைக் கொள்கை',
                'body' => 'We collect only the personal information required to process your donation, issue receipts, and provide donor support. We never sell or share donor information for unrelated marketing, and we never store raw card numbers, CVV, or UPI PINs.',
                'body_ta' => 'நன்கொடை ரசீது வழங்கவும் பக்தர் சேவைக்காகவும் தேவையான தகவல்கள் மட்டுமே சேகரிக்கப்படுகின்றன.',
                'meta_description' => 'Privacy policy and data governance commitments.',
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms of Use',
                'title_ta' => 'பயன்பாட்டு விதிமுறைகள்',
                'body' => 'By using this platform, you agree that all contributions are voluntary, subject to gateway verification, and governed by the policies of the administering trust.',
                'body_ta' => 'இந்தத் தளத்தைப் பயன்படுத்துவதன் மூலம் அனைத்து நன்கொடைகளும் தன்னார்வமானவை என்பதை ஒப்புக்கொள்கிறீர்கள்.',
                'meta_description' => 'Platform terms of use.',
            ],
            [
                'slug' => 'refund-policy',
                'title' => 'Refund & Correction Policy',
                'title_ta' => 'பணம் திரும்பப் பெறுதல் மற்றும் திருத்தக் கொள்கை',
                'body' => 'For duplicate charges, technical errors, or receipt corrections, please contact our support team with your donation reference number within 7 days. Approved refunds are processed back to the original payment method through the payment gateway.',
                'body_ta' => 'இரட்டைக் கட்டணம் அல்லது ரசீது திருத்தங்களுக்கு உங்கள் நன்கொடை குறிப்பு எண்ணுடன் எங்கள் ஆதரவு குழுவைத் தொடர்பு கொள்ளவும்.',
                'meta_description' => 'Refund and receipt correction policy.',
            ],
            [
                'slug' => 'donation-policy',
                'title' => 'Donation Policy',
                'title_ta' => 'நன்கொடை கொள்கை',
                'body' => 'Earmarked donations are used for the designated campaign purpose. In the event a project completes or becomes unfeasible, the trust may reallocate surplus funds to a closely aligned dharmic purpose as disclosed in transparency reports.',
                'body_ta' => 'குறிப்பிட்ட திட்டங்களுக்கான நன்கொடைகள் அந்த நோக்கத்திற்காகவே பயன்படுத்தப்படும்.',
                'meta_description' => 'Donation allocation and stewardship policy.',
            ],
            [
                'slug' => 'cookie-notice',
                'title' => 'Cookie Notice',
                'title_ta' => 'குக்கீ அறிவிப்பு',
                'body' => 'We use essential session, CSRF security, and language preference cookies so checkout and authentication work reliably. Optional analytics cookies are disabled by default.',
                'body_ta' => 'பாதுகாப்பான அமர்வு மற்றும் மொழித் தேர்விற்கு மட்டுமே அத்தியாவசிய குக்கீகள் பயன்படுத்தப்படுகின்றன.',
                'meta_description' => 'Essential cookies and privacy choices.',
            ],
        ];

        foreach ($pages as $page) {
            ContentPage::updateOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['status' => 'published', 'updated_by' => $adminId])
            );
        }

        Setting::updateOrCreate(
            ['key' => 'homepage_hero_notice'],
            ['value' => null, 'type' => 'string', 'group' => 'homepage', 'is_public' => true]
        );
    }
}

