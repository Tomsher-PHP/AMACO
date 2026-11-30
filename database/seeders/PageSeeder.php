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
                    'ar_banner_title' => 'نبني المستقبل بدقة واحترافية',
                    'ar_banner_subtitle' => 'حلول رائدة في المعدات الثقيلة والمقاولات والخدمات الصناعية في دولة الإمارات',
                    'ar_banner_description' => 'مجموعة أماكو تقدم حلولاً متطورة في المقاولات وتوريد وصيانة المعدات الثقيلة والخدمات الصناعية متعددة المجالات في الشرق الأوسط بأعلى معايير الجودة والموثوقية.',
                    'about_subtitle' => 'ABOUT AMACO INVESTMENT',
                    'about_title' => 'A Legacy Of Excellence, Innovation & Growth',
                    'about_short_description' => 'Amaco Investment group was founded in 2004. A locally based company headquartered in Dubai office : The Curve Bldg. Office M61 , Shik Zayed Rd , Dubai , UAE .',
                    'about_description' => "Amaco's history has been characterized by far-reaching decisions and progressive thinking. It is a story of a dynamic, internationally oriented company with an unwavering appreciation of customer needs.\n\nAmaco targets both new and established sectors with a strong commitment to boost business growth and diversification across the U.A.E and regional markets.",
                    'about_button_text' => 'VIEW MORE ABOUT US',
                    'about_button_link' => '/about',
                    'ar_about_subtitle' => 'عن مجموعة أماكو للاستثمار',
                    'ar_about_title' => 'إرث من التميز والابتكار والنمو',
                    'ar_about_short_description' => 'تأسست مجموعة أماكو للاستثمار في عام 2004. وهي شركة وطنية يقع مقرها الرئيسي في دبي: مبنى ذا كيرف، مكتب M61، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة.',
                    'ar_about_description' => "تميز تاريخ أماكو بقرارات بعيدة المدى وتفكير تقدمي، وهي قصة شركة ديناميكية ذات توجه دولي مع تقدير ثابت لاحتياجات العملاء.\n\nتستهدف أماكو القطاعات الجديدة والراسخة مع التزام قوي بتعزيز نمو الأعمال والتنويع عبر أسواق دولة الإمارات والأسواق الإقليمية.",
                    'ar_about_button_text' => 'اقرأ المزيد عنا',
                    'ar_about_button_link' => '/about',
                    'mission_tab_title' => 'MISSION',
                    'mission_title' => 'Why We Exist?',
                    'mission_description' => 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                    'mission_icon' => null,
                    'mission_image' => null,
                    'ar_mission_tab_title' => 'الرسالة',
                    'ar_mission_title' => 'لماذا نحن هنا؟',
                    'ar_mission_description' => 'تتمثل مهمتنا في مساعدة الأفراد والشركات على تحديد وتحقيق أهدافهم المالية وتطلعاتهم في زيادة رأس المال من خلال عملية إدارة مالية شاملة. إن دورنا هو دور المستشار المالي المستقل والموثوق، حيث نقدم خدمات مخصصة بنزاهة لا تهاون فيها.',
                    'vision_tab_title' => 'VISION',
                    'vision_title' => 'Where We Are Headed',
                    'vision_description' => 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                    'vision_icon' => null,
                    'vision_image' => null,
                    'ar_vision_tab_title' => 'الرؤية',
                    'ar_vision_title' => 'إلى أين نتجه؟',
                    'ar_vision_description' => 'أن نكون رواداً استثماريين معترفاً بنا إقليمياً ودولياً، نضع معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة عبر مختلف القطاعات الصناعية والتجارية.',
                    'values_tab_title' => 'VALUES',
                    'values_title' => 'What Guides Us',
                    'values_description' => 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                    'values_icon' => null,
                    'values_image' => null,
                    'ar_values_tab_title' => 'القيم',
                    'ar_values_title' => 'قيمنا ومبادئنا',
                    'ar_values_description' => 'النزاهة والشفافية والابتكار المستمر والالتزام الذي يضع العميل في المقام الأول، تشكل الركائز الأساسية التي توجه كافة قراراتنا الاستراتيجية وشراكاتنا طويلة الأجل.',
                    'tabs' => [
                        [
                            'tab_title' => 'MISSION',
                            'ar_tab_title' => 'الرسالة',
                            'title' => 'Why We Exist?',
                            'ar_title' => 'لماذا نحن هنا؟',
                            'description' => 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                            'ar_description' => 'تتمثل مهمتنا في مساعدة الأفراد والشركات على تحديد وتحقيق أهدافهم المالية وتطلعاتهم في زيادة رأس المال من خلال عملية إدارة مالية شاملة. إن دورنا هو دور المستشار المالي المستقل والموثوق، حيث نقدم خدمات مخصصة بنزاهة لا تهاون فيها.',
                            'icon' => null,
                            'image' => null,
                        ],
                        [
                            'tab_title' => 'VISION',
                            'ar_tab_title' => 'الرؤية',
                            'title' => 'Where We Are Headed',
                            'ar_title' => 'إلى أين نتجه؟',
                            'description' => 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                            'ar_description' => 'أن نكون رواداً استثماريين معترفاً بنا إقليمياً ودولياً، نضع معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة عبر مختلف القطاعات الصناعية والتجارية.',
                            'icon' => null,
                            'image' => null,
                        ],
                        [
                            'tab_title' => 'VALUES',
                            'ar_tab_title' => 'القيم',
                            'title' => 'What Guides Us',
                            'ar_title' => 'قيمنا ومبادئنا',
                            'description' => 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                            'ar_description' => 'النزاهة والشفافية والابتكار المستمر والالتزام الذي يضع العميل في المقام الأول، تشكل الركائز الأساسية التي توجه كافة قراراتنا الاستراتيجية وشراكاتنا طويلة الأجل.',
                            'icon' => null,
                            'image' => null,
                        ],
                    ],
                    'stats_title' => 'Between The Point Of Materials & Construction There Is AMACO',
                    'stats_subtitle' => 'Committed to Boosting Business Growth and Diversification Since 2004.',
                    'stats_description' => 'Its stakes are seen in major business interests, with over 120 enterprises in the Emirates alone. It is globally recognized through its Divisions: Developments, Contracting & Construction, Hotels, Manufacturing.',
                    'ar_stats_title' => 'بين نقطة البداية للمواد والبناء هناك أماكو',
                    'ar_stats_subtitle' => 'ملتزمون بتعزيز نمو الأعمال والتنويع منذ عام 2004.',
                    'ar_stats_description' => 'تتجلى استثماراتها في مصالح تجارية رئيسية، مع أكثر من 120 مؤسسة في دولة الإمارات وحدها. وتحظى بتقدير عالمي من خلال قطاعاتها: التطوير العقاري، المقاولات والبناء، الفنادق، والتصنيع.',
                    'counters' => [
                        [
                            'count' => '14+',
                            'label' => 'Years Of Experience',
                            'ar_label' => 'سنوات من الخبرة',
                            'icon' => null,
                        ],
                        [
                            'count' => '06+',
                            'label' => 'Business Verticles',
                            'ar_label' => 'قطاعات الأعمال',
                            'icon' => null,
                        ],
                        [
                            'count' => '3,500+',
                            'label' => 'Professional Individuals',
                            'ar_label' => 'محترفون ومتخصصون',
                            'icon' => null,
                        ],
                        [
                            'count' => '1,000+',
                            'label' => 'Completed Projects',
                            'ar_label' => 'مشاريع منجزة',
                            'icon' => null,
                        ],
                    ],
                    'services_title' => 'You Have A Need, We Have The SOLUTION',
                    'ar_services_title' => 'لديك احتياج، ولدينا الحل',
                    'selected_services' => $selectedServiceIds,
                    'features_title' => 'High-Performance Concrete Engineered For Strength, Durability & Efficiency',
                    'ar_features_title' => 'خرسانة عالية الأداء مصممة للقوة والمتانة والكفاءة',
                    'features' => [
                        [
                            'title' => '100% Durable',
                            'ar_title' => 'متانة 100%',
                            'description' => 'One of the chief characteristics influencing durability of concrete is its permeability to increase of water and other potentially deleterious materials',
                            'ar_description' => 'إحدى الخصائص الرئيسية المؤثرة في متانة الخرسانة هي نفاذيتها لمقاومة تسرب المياه والمواد الضارة الأخرى.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Grades of Concrete',
                            'ar_title' => 'درجات الخرسانة',
                            'description' => 'Our Concrete is known by its grade which is designated as C20, C40, C60',
                            'ar_description' => 'تتميز خرسانتنا بدرجات جودتها العالية المصنفة كـ C20 وC40 وC60.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Thermal Conductivity',
                            'ar_title' => 'التوصيل الحراري',
                            'description' => 'Concrete has moderate thermal conductivity, much lower than metals, but significantly higher than other building materials such as wood',
                            'ar_description' => 'تمتلك الخرسانة موصلية حرارية معتدلة، أقل بكثير من المعادن ولكنها أعلى بكثير من مواد البناء الأخرى كالخشب.',
                            'icon' => null,
                        ],
                    ],
                    'strategic_vision_title' => 'Our Strategic Vision AMACO Integrated Model',
                    'ar_strategic_vision_title' => 'رؤيتنا الاستراتيجية: نموذج أماكو المتكامل',
                    'strategic_vision_description' => 'AMACO Investment Group aims to build a fully integrated economic model based on smart synergy between industry and real estate. This strategic vision begins with industrial infrastructure and evolves into a cohesive and self-sustaining investment entity that balances growth, sustainability, and economic independence.',
                    'ar_strategic_vision_description' => 'تهدف مجموعة أماكو للاستثمار إلى بناء نموذج اقتصادي متكامل قائم على التآزر الذكي بين الصناعة والعقارات، وتبدأ هذه الرؤية الاستراتيجية من البنية التحتية الصناعية وتتطور إلى كيان استثماري متماسك ومكتفٍ ذاتياً يوازن بين النمو والاستدامة والاستقلال الاقتصادي.',
                    'strategic_tabs' => [
                        [
                            'key' => 'real_estate',
                            'tab_label' => 'REAL ESTATE',
                            'ar_tab_label' => 'العقارات',
                            'title' => 'Launch of Riyah Bainona Real Estate',
                            'ar_title' => 'إطلاق شركة رياح بينونة العقارية',
                            'description' => 'To accelerate liquidity and support industrial operations, a dedicated real estate entity was founded: Riyah Bainona Real Estate. The company initiated its first project under a joint-investment model, aiming to generate flexible cash flow and recycle profits to reinforce the industrial base.',
                            'ar_description' => 'لتسريع السيولة ودعم العمليات الصناعية، تم تأسيس كيان عقاري متخصص: شركة رياح بينونة العقارية. وقد بدأت الشركة أول مشاريعها بنموذج استثماري مشترك يهدف إلى توليد تدفقات نقدية مرنة وإعادة تدوير الأرباح لتعزيز القاعدة الصناعية.',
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
                            'ar_title' => 'تمكين القدرات الصناعية',
                            'description' => 'Developing robust industrial foundations and modern infrastructure to deliver high-quality materials and manufacturing solutions across regional projects.',
                            'ar_description' => 'تطوير أسس صناعية قوية وبنية تحتية حديثة لتقديم مواد عالية الجودة وحلول تصنيع متطورة عبر المشاريع الإقليمية.',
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
                            'ar_title' => 'خلق قيمة مستدامة',
                            'description' => 'Strategic capital allocation and dynamic investment vehicles engineered to maximize long-term returns, financial strength, and market leadership.',
                            'ar_description' => 'تخصيص استراتيجي لرأس المال وأدوات استثمارية ديناميكية مصممة لتعظيم العوائد طويلة الأجل والقوة المالية والريادة السوقية.',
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
