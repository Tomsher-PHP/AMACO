<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $defaultServices = [
            ['name' => 'Building Materials', 'slug' => 'building-materials', 'title' => 'Building Materials'],
            ['name' => 'Concrete Solutions', 'slug' => 'concrete-solutions', 'title' => 'Concrete Solutions'],
            ['name' => 'Contracting', 'slug' => 'contracting', 'title' => 'Contracting'],
            ['name' => 'Transportation', 'slug' => 'transportation', 'title' => 'Transportation'],
        ];

        $selectedServiceIds = [];
        foreach ($defaultServices as $ds) {
            $service = Service::firstOrCreate(
                ['slug' => $ds['slug']],
                [
                    'name' => $ds['name'],
                    'title' => $ds['title'],
                    'status' => 1,
                ]
            );
            $selectedServiceIds[] = $service->id;
        }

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
                    'ar_banner_title' => 'نبني المستقبل بدقة واقتدار',
                    'ar_banner_subtitle' => 'حلول رائدة في المعدات الثقيلة والمقاولات والخدمات الصناعية في دولة الإمارات',
                    'ar_banner_description' => 'تقدم مجموعة أماكو خدمات مقاولات متطورة، وتوريد وصيانة المعدات الثقيلة، وخدمات صناعية متعددة التخصصات في الشرق الأوسط بأعلى معايير الجودة والموثوقية.',
                    'about_subtitle' => 'ABOUT AMACO INVESTMENT',
                    'about_title' => 'A Legacy Of Excellence, Innovation & Growth',
                    'about_short_description' => 'Amaco Investment group was founded in 2004. A locally based company headquartered in Dubai office : The Curve Bldg. Office M61 , Shik Zayed Rd , Dubai , UAE .',
                    'about_description' => "Amaco's history has been characterized by far-reaching decisions and progressive thinking. It is a story of a dynamic, internationally oriented company with an unwavering appreciation of customer needs.\n\nAmaco targets both new and established sectors with a strong commitment to boost business growth and diversification across the U.A.E and regional markets.",
                    'about_button_text' => 'VIEW MORE ABOUT US',
                    'about_button_link' => '/about',
                    'ar_about_subtitle' => 'عن أماكو للاستثمار',
                    'ar_about_title' => 'إرث عريق من التميز والابتكار والنمو',
                    'ar_about_short_description' => 'تأسست مجموعة أماكو للاستثمار في عام 2004، وهي شركة وطنية يقع مقرها الرئيسي في دبي: مبنى ذا كيرف، مكتب M61، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة.',
                    'ar_about_description' => "تميز مسار أماكو بقرارات استراتيجية بعيدة المدى وتفكير متطور، يجسد مسيرة شركة ديناميكية ذات رؤية دولية وتقدير راسخ لتطلعات عملائها.\n\nتستهدف أماكو القطاعات الحيوية والناشئة مع التزام وثيق بدفع عجلة نمو الأعمال وتوسيع آفاق التنويع الاستثماري في أسواق دولة الإمارات والمنطقة.",
                    'ar_about_button_text' => 'تعرف على المزيد عنا',
                    'ar_about_button_link' => '/about',
                    'mission_tab_title' => 'MISSION',
                    'mission_title' => 'Why We Exist?',
                    'mission_description' => 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                    'mission_icon' => null,
                    'mission_image' => null,
                    'ar_mission_tab_title' => 'رسالتنا',
                    'ar_mission_title' => 'لماذا نحن هنا؟',
                    'ar_mission_description' => 'تتمثل مهمتنا في تمكين الأفراد والشركات من تحديد أهدافهم المالية وتطلعاتهم التمويلية وتحقيقها عبر منهجية إدارة مالية شاملة. إننا نؤدي دور المستشار المالي الموثوق والمستقل، ونقدم خدمات مخصصة بأعلى معايير النزاهة والاحترافية.',
                    'vision_tab_title' => 'VISION',
                    'vision_title' => 'Where We Are Headed',
                    'vision_description' => 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                    'vision_icon' => null,
                    'vision_image' => null,
                    'ar_vision_tab_title' => 'رؤيتنا',
                    'ar_vision_title' => 'إلى أين نمضي؟',
                    'ar_vision_description' => 'أن نكون رواداً استثماريين معترفاً بنا عالمياً، نرسخ معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة في مختلف القطاعات.',
                    'values_tab_title' => 'VALUES',
                    'values_title' => 'What Guides Us',
                    'values_description' => 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                    'values_icon' => null,
                    'values_image' => null,
                    'ar_values_tab_title' => 'قيمنا',
                    'ar_values_title' => 'ما يوجه مسيرتنا',
                    'ar_values_description' => 'تشكل النزاهة والشفافية والابتكار المستمر والتفاني في خدمة العميل الركائز الأساسية التي ترشد كل قرار استراتيجي وشراكة طويلة الأمد نبنيها.',
                    'tabs' => [
                        [
                            'tab_title' => 'MISSION',
                            'ar_tab_title' => 'رسالتنا',
                            'title' => 'Why We Exist?',
                            'ar_title' => 'لماذا نحن هنا؟',
                            'description' => 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                            'ar_description' => 'تتمثل مهمتنا في تمكين الأفراد والشركات من تحديد أهدافهم المالية وتطلعاتهم التمويلية وتحقيقها عبر منهجية إدارة مالية شاملة. إننا نؤدي دور المستشار المالي الموثوق والمستقل، ونقدم خدمات مخصصة بأعلى معايير النزاهة والاحترافية.',
                            'icon' => null,
                            'image' => null,
                        ],
                        [
                            'tab_title' => 'VISION',
                            'ar_tab_title' => 'رؤيتنا',
                            'title' => 'Where We Are Headed',
                            'ar_title' => 'إلى أين نمضي؟',
                            'description' => 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                            'ar_description' => 'أن نكون رواداً استثماريين معترفاً بنا عالمياً، نرسخ معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة في مختلف القطاعات.',
                            'icon' => null,
                            'image' => null,
                        ],
                        [
                            'tab_title' => 'VALUES',
                            'ar_tab_title' => 'قيمنا',
                            'title' => 'What Guides Us',
                            'ar_title' => 'ما يوجه مسيرتنا',
                            'description' => 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                            'ar_description' => 'تشكل النزاهة والشفافية والابتكار المستمر والتفاني في خدمة العميل الركائز الأساسية التي ترشد كل قرار استراتيجي وشراكة طويلة الأمد نبنيها.',
                            'icon' => null,
                            'image' => null,
                        ],
                    ],
                    'stats_title' => 'Between The Point Of Materials & Construction There Is AMACO',
                    'stats_subtitle' => 'Committed to Boosting Business Growth and Diversification Since 2004.',
                    'stats_description' => 'Its stakes are seen in major business interests, with over 120 enterprises in the Emirates alone. It is globally recognized through its Divisions: Developments, Contracting & Construction, Hotels, Manufacturing.',
                    'ar_stats_title' => 'بين نقطة البداية للمواد وعالم البناء.. هناك أماكو',
                    'ar_stats_subtitle' => 'ملتزمون بتعزيز نمو الأعمال وتنويع الاستثمارات منذ عام 2004.',
                    'ar_stats_description' => 'تتجسد استثماراتها في كبرى المشاريع التجارية بأكثر من 120 مؤسسة في دولة الإمارات وحدها، وتحظى بمكانة معترف بها عالمياً عبر قطاعاتها: التطوير العقاري، المقاولات والإنشاءات، الفندقة، والتصنيع.',
                    'counters' => [
                        [
                            'count' => '14+',
                            'label' => 'Years Of Experience',
                            'ar_label' => 'سنوات من الخبرة والريادة',
                            'icon' => null,
                        ],
                        [
                            'count' => '06+',
                            'label' => 'Business Verticles',
                            'ar_label' => 'قطاعات أعمال رئيسية',
                            'icon' => null,
                        ],
                        [
                            'count' => '3,500+',
                            'label' => 'Professional Individuals',
                            'ar_label' => 'كفاءات ومتخصصون',
                            'icon' => null,
                        ],
                        [
                            'count' => '1,000+',
                            'label' => 'Completed Projects',
                            'ar_label' => 'مشاريع منجزة بنجاح',
                            'icon' => null,
                        ],
                    ],
                    'services_title' => 'You Have A Need, We Have The SOLUTION',
                    'ar_services_title' => 'لديك احتياج.. ولدينا الحل المتكامل',
                    'selected_services' => $selectedServiceIds,
                    'features_title' => 'High-Performance Concrete Engineered For Strength, Durability & Efficiency',
                    'ar_features_title' => 'خرسانة عالية الأداء مصممة للقوة والمتانة والكفاءة القصوى',
                    'features' => [
                        [
                            'title' => '100% Durable',
                            'ar_title' => 'متانة فائقة 100%',
                            'description' => 'One of the chief characteristics influencing durability of concrete is its permeability to increase of water and other potentially deleterious materials',
                            'ar_description' => 'إحدى الخصائص الجوهرية المؤثرة في متانة الخرسانة هي مقاومتها العالية للنفاذية لمنع تسرب المياه والمواد الضارة المؤثرة على البنية الإنشائية.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Grades of Concrete',
                            'ar_title' => 'درجات الخرسانة المعتمدة',
                            'description' => 'Our Concrete is known by its grade which is designated as C20, C40, C60',
                            'ar_description' => 'تشتهر خرسانتنا بدرجاتها المعتمدة والمصممة بدقة وتشمل تصنيفات C20 وC40 وC60 لتلبية متطلبات المشاريع المتنوعة.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Thermal Conductivity',
                            'ar_title' => 'الموصلية والعزل الحراري',
                            'description' => 'Concrete has moderate thermal conductivity, much lower than metals, but significantly higher than other building materials such as wood',
                            'ar_description' => 'تتمتع الخرسانة بموصلية حرارية متوازنة، وهي أقل بكثير من المعادن مع توفير كفاءة عزل أعلى مقارنة بمواد البناء التقليدية.',
                            'icon' => null,
                        ],
                    ],
                    'strategic_vision_title' => 'Our Strategic Vision AMACO Integrated Model',
                    'ar_strategic_vision_title' => 'رؤيتنا الاستراتيجية: نموذج أماكو المتكامل',
                    'strategic_vision_description' => 'AMACO Investment Group aims to build a fully integrated economic model based on smart synergy between industry and real estate. This strategic vision begins with industrial infrastructure and evolves into a cohesive and self-sustaining investment entity that balances growth, sustainability, and economic independence.',
                    'ar_strategic_vision_description' => 'تهدف مجموعة أماكو للاستثمار إلى بناء نموذج اقتصادي متكامل يرتكز على التكامل الذكي بين الصناعة والعقارات؛ تنطلق هذه الرؤية الاستراتيجية من البنية التحتية الصناعية وتتطور نحو كيان استثماري متماسك ومكتفٍ ذاتياً يحقق التوازن بين النمو والاستدامة والاستقلال الاقتصادي.',
                    'strategic_tabs' => [
                        [
                            'key' => 'real_estate',
                            'tab_label' => 'REAL ESTATE',
                            'ar_tab_label' => 'العقارات',
                            'title' => 'Launch of Riyah Bainona Real Estate',
                            'ar_title' => 'إطلاق شركة رياح بينونة العقارية',
                            'description' => 'To accelerate liquidity and support industrial operations, a dedicated real estate entity was founded: Riyah Bainona Real Estate. The company initiated its first project under a joint-investment model, aiming to generate flexible cash flow and recycle profits to reinforce the industrial base.',
                            'ar_description' => 'لتعزيز السيولة ودعم العمليات الصناعية، تأسست ذراع عقارية متخصصة: شركة رياح بينونة العقارية. وقد أطلقت الشركة أول مشاريعها وفق نموذج استثماري مشترك يهدف إلى توليد تدفقات نقدية مرنة وإعادة توجيه العوائد لتعزيز القاعدة الصناعية.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                        [
                            'key' => 'industrial',
                            'tab_label' => 'INDUSTRIAL',
                            'ar_tab_label' => 'الصناعة',
                            'title' => 'Empowering Industrial Capabilities',
                            'ar_title' => 'تمكين القدرات الصناعية المتقدمة',
                            'description' => 'Developing robust industrial foundations and modern infrastructure to deliver high-quality materials and manufacturing solutions across regional projects.',
                            'ar_description' => 'تطوير أسس صناعية راسخة وبنية تحتية متطورة لتقديم مواد عالية الجودة وحلول تصنيع استثنائية لمختلف المشاريع الإقليمية الكبرى.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                        [
                            'key' => 'investment',
                            'tab_label' => 'INVESTMENT',
                            'ar_tab_label' => 'الاستثمار',
                            'title' => 'Sustainable Value Creation',
                            'ar_title' => 'بناء قيمة استثمارية مستدامة',
                            'description' => 'Strategic capital allocation and dynamic investment vehicles engineered to maximize long-term returns, financial strength, and market leadership.',
                            'ar_description' => 'تخصيص استراتيجي مدروس لرأس المال وتطوير أدوات استثمارية ديناميكية تهدف إلى تعظيم العوائد طويلة الأجل وتعزيز القوة المالية والريادة السوقية.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                    ],
                    'news_title' => 'News & Events',
                    'ar_news_title' => 'الأخبار والفعاليات',
                    'faq_title' => 'Frequently Asked Questions',
                    'ar_faq_title' => 'الأسئلة الشائعة',
                    'faq_category_id' => 1,
                    'meta_title' => 'Home',
                    'meta_description' => 'Home Meta Description',
                    'ar_meta_title' => 'الرئيسية | مجموعة أماكو للاستثمار',
                    'ar_meta_description' => 'مجموعة أماكو للاستثمار - حلول رائدة في المقاولات والمعدات الثقيلة والصناعة والتطوير العقاري في دولة الإمارات العربية المتحدة',
                ]),
                'status' => 1,
            ],
            [
                'type' => 'about_us',
                'slug' => 'About Us',
                'data' => json_encode([
                    'type' => 'about_us',
                    'banner_title' => 'ABOUT AMACO',
                    'ar_banner_title' => 'عن أماكو',
                    'banner_image' => null,
                    'banner_mobile_image' => null,
                    'ar_banner_image' => null,
                    'ar_banner_mobile_image' => null,
                ]),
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
