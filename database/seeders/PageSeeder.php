<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'type' => 'home',
                'slug' => 'Home',
                'data' => json_encode([
                    'type' => 'home',
                    'banner_title' => 'Building Tomorrow with Precision & Power',
                    'banner_subtitle' => 'Leading Heavy Equipment, Construction & Industrial Solutions in the UAE',
                    'banner_description' => 'AMACO Group delivers cutting-edge contracting, heavy equipment machinery, and multidisciplinary industrial services across the Middle East with uncompromising quality and reliability.',
                    'banner_media_type' => 'image',
                    'banner_image' => null,
                    'banner_video_url' => null,
                    'ar_banner_title' => 'نبني المستقبل بدقة واحترافية',
                    'ar_banner_subtitle' => 'حلول رائدة في المعدات الثقيلة والمقاولات والخدمات الصناعية في دولة الإمارات',
                    'ar_banner_description' => 'مجموعة أماكو تقدم حلولاً متطورة في المقاولات وتوريد وصيانة المعدات الثقيلة والخدمات الصناعية متعددة المجالات في الشرق الأوسط بأعلى معايير الجودة والموثوقية.',
                    'about_subtitle' => 'ABOUT AMACO INVESTMENT',
                    'about_title' => 'A Legacy Of Excellence, Innovation & Growth',
                    'about_short_description' => 'Amaco Investment group was founded in 2004. A locally based company headquartered in Dubai office : The Curve Bldg. Office M61 , Shik Zayed Rd , Dubai , UAE .',
                    'about_description' => "Amaco's history has been characterized by far-reaching decisions and progressive thinking. It is a story of a dynamic, internationally oriented company with an unwavering appreciation of customer needs.\n\nAmaco targets both new and established sectors with a strong commitment to boost business growth and diversification across the U.A.E and regional markets.",
                    'about_button_text' => 'VIEW MORE ABOUT US',
                    'about_button_link' => '/about',
                    'about_image' => null,
                    'ar_about_subtitle' => 'عن مجموعة أماكو للاستثمار',
                    'ar_about_title' => 'إرث من التميز والابتكار والنمو',
                    'ar_about_short_description' => 'تأسست مجموعة أماكو للاستثمار في عام 2004. وهي شركة وطنية يقع مقرها الرئيسي في دبي: مبنى ذا كيرف، مكتب M61، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة.',
                    'ar_about_description' => "تميز تاريخ أماكو بقرارات بعيدة المدى وتفكير تقدمي، وهي قصة شركة ديناميكية ذات توجه دولي مع تقدير ثابت لاحتياجات العملاء.\n\nتستهدف أماكو القطاعات الجديدة والراسخة مع التزام قوي بتعزيز نمو الأعمال والتنويع عبر أسواق دولة الإمارات والأسواق الإقليمية.",
                    'ar_about_button_text' => 'اقرأ المزيد عنا',
                    'ar_about_button_link' => '/about',
                    'meta_title' => 'Home',
                    'meta_description' => 'Home Meta Description',
                ]),
                'status' => 1,
            ],
            [
                'type' => 'about_us',
                'slug' => 'About Us',
                'data' => json_encode(['type' => 'about_us']),
                'status' => 1,
            ],
            [
                'type' => 'contact_us',
                'slug' => 'Contact Us',
                'data' => json_encode(['type' => 'contact_us']),
                'status' => 1,
            ],
            [
                'type' => 'service_listing',
                'slug' => 'Services Listing Page',
                'data' => json_encode(['type' => 'service_listing']),
                'status' => 1,
            ],
            [
                'type' => 'service_details',
                'slug' => 'Service Details Page',
                'data' => json_encode(['type' => 'service_details']),
                'status' => 1,
            ],
            [
                'type' => 'blog_listing',
                'slug' => 'Blogs Listing',
                'data' => json_encode(['type' => 'blog_listing']),
                'status' => 1,
            ],
            [
                'type' => 'blog_details',
                'slug' => 'Blog Details',
                'data' => json_encode(['type' => 'blog_details']),
                'status' => 1,
            ],
            [
                'type' => 'subsidiary_listing',
                'slug' => 'Subsidiary Listing',
                'data' => json_encode(['type' => 'subsidiary_listing']),
                'status' => 1,
            ],
            [
                'type' => 'subsidiary_single_page',
                'slug' => 'Subsidiary Single',
                'data' => json_encode(['type' => 'subsidiary_single_page']),
                'status' => 1,
            ],
            [
                'type' => 'careers',
                'slug' => 'Careers',
                'data' => json_encode(['type' => 'careers']),
                'status' => 1,
            ],
            [
                'type' => 'terms',
                'slug' => 'Terms & Conditions',
                'data' => json_encode(['type' => 'terms']),
                'status' => 1,
            ],
            [
                'type' => 'privacy_policy',
                'slug' => 'Privacy Policy',
                'data' => json_encode(['type' => 'privacy_policy']),
                'status' => 1,
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['type' => $pageData['type']],
                [
                    'slug' => $pageData['slug'],
                    'data' => $pageData['data'],
                    'status' => $pageData['status'],
                ]
            );
        }
    }
}
