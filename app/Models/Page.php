<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class Page extends Model
{
    protected $fillable = [
        'slug', 'status', 'type', 'page_key', 'data'
    ];

    /**
     * Get content value with automatic Arabic translation support.
     * When locale is Arabic ('ar' or 'ae'), it checks for 'ar_' . $key first,
     * then falls back to $key.
     *
     * @param string $key
     * @param string|null $lang
     * @return mixed
     */
    public function getContent($key, $lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $settings = json_decode($this->data, true) ?: [];

        if (in_array(strtolower($lang), ['ar', 'ae'])) {
            if (!empty($settings['ar_' . $key])) {
                return $settings['ar_' . $key];
            }
        }

        return $settings[$key] ?? null;
    }

    /**
     * Alias for getContent()
     *
     * @param string $key
     * @param string|null $lang
     * @return mixed
     */
    public function getData($key, $lang = null)
    {
        return $this->getContent($key, $lang);
    }

    /**
     * Legacy helper used across views - now reads dynamically from $this->data.
     *
     * @param string $field
     * @param string|false $lang
     * @return mixed
     */
    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang == false ? App::getLocale() : $lang;
        return $this->getContent($field, $lang) ?? ($this->$field ?? null);
    }

    /**
     * Get tabs list with automatic Arabic translation support.
     * Supports dynamic tabs repeater, with seamless fallback to Mission, Vision, and Values defaults.
     *
     * @param string|null $lang
     * @return array
     */
    public function getTabs($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        // 1. If explicit dynamic tabs array exists, use it
        if (!empty($settings['tabs']) && is_array($settings['tabs'])) {
            $tabs = [];
            foreach ($settings['tabs'] as $tab) {
                if (empty($tab['tab_title']) && empty($tab['ar_tab_title']) && empty($tab['title'])) {
                    continue;
                }
                $tabs[] = [
                    'tab_title' => ($isAr && !empty($tab['ar_tab_title'])) ? $tab['ar_tab_title'] : ($tab['tab_title'] ?? ''),
                    'title' => ($isAr && !empty($tab['ar_title'])) ? $tab['ar_title'] : ($tab['title'] ?? ''),
                    'description' => ($isAr && !empty($tab['ar_description'])) ? $tab['ar_description'] : ($tab['description'] ?? ''),
                    'icon' => $tab['icon'] ?? null,
                    'image' => $tab['image'] ?? null,
                    'raw' => $tab,
                ];
            }
            if (!empty($tabs)) {
                return $tabs;
            }
        }

        // 2. Fallback to default 3 tabs (Mission, Vision, Values) from settings
        return [
            [
                'tab_title' => $this->getContent('mission_tab_title', $lang) ?: ($isAr ? 'الرسالة' : 'MISSION'),
                'title' => $this->getContent('mission_title', $lang) ?: ($isAr ? 'لماذا نحن هنا؟' : 'Why We Exist?'),
                'description' => $this->getContent('mission_description', $lang) ?: '',
                'icon' => $settings['mission_icon'] ?? null,
                'image' => $settings['mission_image'] ?? null,
                'raw' => [
                    'tab_title' => $settings['mission_tab_title'] ?? 'MISSION',
                    'ar_tab_title' => $settings['ar_mission_tab_title'] ?? 'الرسالة',
                    'title' => $settings['mission_title'] ?? 'Why We Exist?',
                    'ar_title' => $settings['ar_mission_title'] ?? 'لماذا نحن هنا؟',
                    'description' => $settings['mission_description'] ?? '',
                    'ar_description' => $settings['ar_mission_description'] ?? '',
                    'icon' => $settings['mission_icon'] ?? null,
                    'image' => $settings['mission_image'] ?? null,
                ]
            ],
            [
                'tab_title' => $this->getContent('vision_tab_title', $lang) ?: ($isAr ? 'الرؤية' : 'VISION'),
                'title' => $this->getContent('vision_title', $lang) ?: ($isAr ? 'إلى أين نتجه؟' : 'Where We Are Headed'),
                'description' => $this->getContent('vision_description', $lang) ?: '',
                'icon' => $settings['vision_icon'] ?? null,
                'image' => $settings['vision_image'] ?? null,
                'raw' => [
                    'tab_title' => $settings['vision_tab_title'] ?? 'VISION',
                    'ar_tab_title' => $settings['ar_vision_tab_title'] ?? 'الرؤية',
                    'title' => $settings['vision_title'] ?? 'Where We Are Headed',
                    'ar_title' => $settings['ar_vision_title'] ?? 'إلى أين نتجه؟',
                    'description' => $settings['vision_description'] ?? '',
                    'ar_description' => $settings['ar_vision_description'] ?? '',
                    'icon' => $settings['vision_icon'] ?? null,
                    'image' => $settings['vision_image'] ?? null,
                ]
            ],
            [
                'tab_title' => $this->getContent('values_tab_title', $lang) ?: ($isAr ? 'القيم' : 'VALUES'),
                'title' => $this->getContent('values_title', $lang) ?: ($isAr ? 'قيمنا ومبادئنا' : 'What Guides Us'),
                'description' => $this->getContent('values_description', $lang) ?: '',
                'icon' => $settings['values_icon'] ?? null,
                'image' => $settings['values_image'] ?? null,
                'raw' => [
                    'tab_title' => $settings['values_tab_title'] ?? 'VALUES',
                    'ar_tab_title' => $settings['ar_values_tab_title'] ?? 'القيم',
                    'title' => $settings['values_title'] ?? 'What Guides Us',
                    'ar_title' => $settings['ar_values_title'] ?? 'قيمنا ومبادئنا',
                    'description' => $settings['values_description'] ?? '',
                    'ar_description' => $settings['ar_values_description'] ?? '',
                    'icon' => $settings['values_icon'] ?? null,
                    'image' => $settings['values_image'] ?? null,
                ]
            ],
        ];
    }

    /**
     * Get statistics/counters list with automatic Arabic translation support.
     *
     * @param string|null $lang
     * @return array
     */
    public function getCounters($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        if (!empty($settings['counters']) && is_array($settings['counters'])) {
            $counters = [];
            foreach ($settings['counters'] as $item) {
                if (empty($item['count']) && empty($item['label']) && empty($item['ar_label'])) {
                    continue;
                }
                $counters[] = [
                    'count' => $item['count'] ?? '',
                    'label' => ($isAr && !empty($item['ar_label'])) ? $item['ar_label'] : ($item['label'] ?? ''),
                    'icon' => $item['icon'] ?? null,
                    'raw' => $item,
                ];
            }
            if (!empty($counters)) {
                return $counters;
            }
        }

        // Fallback default 4 counters
        return [
            ['count' => '14+', 'label' => $isAr ? 'سنوات من الخبرة' : 'Years Of Experience', 'icon' => null],
            ['count' => '06+', 'label' => $isAr ? 'قطاعات الأعمال' : 'Business Verticles', 'icon' => null],
            ['count' => '3,500+', 'label' => $isAr ? 'محترفون ومتخصصون' : 'Professional Individuals', 'icon' => null],
            ['count' => '1,000+', 'label' => $isAr ? 'مشاريع منجزة' : 'Completed Projects', 'icon' => null],
        ];
    }

    /**
     * Get dynamic timeline milestones with Arabic support.
     *
     * @param string|null $lang
     * @return array
     */
    public function getTimeline($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        if (!empty($settings['timeline']) && is_array($settings['timeline'])) {
            $items = [];
            foreach ($settings['timeline'] as $item) {
                if (empty($item['year']) && empty($item['title']) && empty($item['ar_title'])) {
                    continue;
                }
                $items[] = [
                    'year' => $item['year'] ?? '',
                    'title' => ($isAr && !empty($item['ar_title'])) ? $item['ar_title'] : ($item['title'] ?? ''),
                    'description' => ($isAr && !empty($item['ar_description'])) ? $item['ar_description'] : ($item['description'] ?? ''),
                    'image' => $item['image'] ?? null,
                    'raw' => $item,
                ];
            }
            if (!empty($items)) {
                return $items;
            }
        }

        return [];
    }

    /**
     * Get dynamic multiple contact locations with Arabic support.
     *
     * @param string|null $lang
     * @return array
     */
    public function getLocations($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        $locations = $settings['contact_locations'] ?? ($settings['locations'] ?? []);
        if (!empty($locations) && is_array($locations)) {
            $items = [];
            foreach ($locations as $item) {
                if (empty($item['title']) && empty($item['ar_title']) && empty($item['name']) && empty($item['address'])) {
                    continue;
                }
                $title = ($isAr && !empty($item['ar_title'])) ? $item['ar_title'] : ($item['title'] ?? ($item['name'] ?? ''));
                $address = ($isAr && !empty($item['ar_address'])) ? $item['ar_address'] : ($item['address'] ?? '');
                $emailSubtitle = ($isAr && !empty($item['ar_email_subtitle'])) ? $item['ar_email_subtitle'] : ($item['email_subtitle'] ?? 'Please mail us at');
                $phoneSubtitle = ($isAr && !empty($item['ar_phone_subtitle'])) ? $item['ar_phone_subtitle'] : ($item['phone_subtitle'] ?? 'Call us at');
                $addressSubtitle = ($isAr && !empty($item['ar_address_subtitle'])) ? $item['ar_address_subtitle'] : ($item['address_subtitle'] ?? 'Address');

                $items[] = [
                    'title' => $title,
                    'email' => $item['email'] ?? '',
                    'email_subtitle' => $emailSubtitle,
                    'phone' => $item['phone'] ?? '',
                    'phone_subtitle' => $phoneSubtitle,
                    'address' => $address,
                    'address_subtitle' => $addressSubtitle,
                    'image' => $item['image'] ?? null,
                    'map_url' => $item['map_url'] ?? '',
                    'raw' => $item,
                ];
            }
            if (!empty($items)) {
                return $items;
            }
        }

        return [];
    }

    /**
     * Get selected services for display on the home page.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSelectedServices()
    {
        $settings = json_decode($this->data, true) ?: [];
        $serviceIds = $settings['selected_services'] ?? ($settings['services'] ?? []);

        if (!empty($serviceIds) && is_array($serviceIds)) {
            $services = Service::whereIn('id', $serviceIds)->get();
            if ($services->isNotEmpty()) {
                return $services;
            }
        }

        return Service::where('status', 1)->take(4)->get();
    }

    /**
     * Get features / key strategies list with automatic Arabic translation support.
     *
     * @param string|null $lang
     * @return array
     */
    public function getFeatures($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        $items = $settings['features'] ?? ($settings['strategies'] ?? []);
        if (!empty($items) && is_array($items)) {
            $features = [];
            foreach ($items as $item) {
                if (empty($item['title']) && empty($item['ar_title'])) {
                    continue;
                }
                $features[] = [
                    'title' => ($isAr && !empty($item['ar_title'])) ? $item['ar_title'] : ($item['title'] ?? ''),
                    'description' => ($isAr && !empty($item['ar_description'])) ? $item['ar_description'] : ($item['description'] ?? ''),
                    'icon' => $item['icon'] ?? null,
                    'raw' => $item,
                ];
            }
            if (!empty($features)) {
                return $features;
            }
        }

        // Fallback default 3 features
        return [
            [
                'title' => $isAr ? 'متانة 100%' : '100% Durable',
                'description' => $isAr
                    ? 'إحدى الخصائص الرئيسية المؤثرة في متانة الخرسانة هي نفاذيتها لمقاومة تسرب المياه والمواد الضارة الأخرى.'
                    : 'One of the chief characteristics influencing durability of concrete is its permeability to increase of water and other potentially deleterious materials',
                'icon' => null,
            ],
            [
                'title' => $isAr ? 'درجات الخرسانة' : 'Grades of Concrete',
                'description' => $isAr
                    ? 'تتميز خرسانتنا بدرجات جودتها العالية المصنفة كـ C20 وC40 وC60.'
                    : 'Our Concrete is known by its grade which is designated as C20, C40, C60',
                'icon' => null,
            ],
            [
                'title' => $isAr ? 'التوصيل الحراري' : 'Thermal Conductivity',
                'description' => $isAr
                    ? 'تمتلك الخرسانة موصلية حرارية معتدلة، أقل بكثير من المعادن ولكنها أعلى بكثير من مواد البناء الأخرى كالخشب.'
                    : 'Concrete has moderate thermal conductivity, much lower than metals, but significantly higher than other building materials such as wood',
                'icon' => null,
            ],
        ];
    }

    /**
     * Get Strategic Vision 3 fixed tabs with dynamic data and background images.
     *
     * @param string|null $lang
     * @return array
     */
    public function getStrategicTabs($lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $isAr = in_array(strtolower($lang), ['ar', 'ae']);
        $settings = json_decode($this->data, true) ?: [];

        $tabs = $settings['strategic_tabs'] ?? [];
        if (!empty($tabs) && is_array($tabs)) {
            $result = [];
            foreach ($tabs as $tab) {
                $result[] = [
                    'key' => $tab['key'] ?? '',
                    'tab_label' => ($isAr && !empty($tab['ar_tab_label'])) ? $tab['ar_tab_label'] : ($tab['tab_label'] ?? ''),
                    'title' => ($isAr && !empty($tab['ar_title'])) ? $tab['ar_title'] : ($tab['title'] ?? ''),
                    'description' => ($isAr && !empty($tab['ar_description'])) ? $tab['ar_description'] : ($tab['description'] ?? ''),
                    'icon' => $tab['icon'] ?? null,
                    'bg_image' => $tab['bg_image'] ?? null,
                    'button_text' => ($isAr && !empty($tab['ar_button_text'])) ? $tab['ar_button_text'] : ($tab['button_text'] ?? 'CONTACT US'),
                    'button_link' => $tab['button_link'] ?? '/contact-us',
                    'raw' => $tab,
                ];
            }
            if (!empty($result)) {
                return $result;
            }
        }

        // Fallback default 3 tabs
        return [
            [
                'key' => 'real_estate',
                'tab_label' => $isAr ? 'العقارات' : 'REAL ESTATE',
                'title' => $isAr ? 'إطلاق شركة رياح بينونة العقارية' : 'Launch of Riyah Bainona Real Estate',
                'description' => $isAr
                    ? 'لتسريع السيولة ودعم العمليات الصناعية، تم تأسيس كيان عقاري متخصص: شركة رياح بينونة العقارية. وقد بدأت الشركة أول مشاريعها بنموذج استثماري مشترك يهدف إلى توليد تدفقات نقدية مرنة وإعادة تدوير الأرباح لتعزيز القاعدة الصناعية.'
                    : 'To accelerate liquidity and support industrial operations, a dedicated real estate entity was founded: Riyah Bainona Real Estate. The company initiated its first project under a joint-investment model, aiming to generate flexible cash flow and recycle profits to reinforce the industrial base.',
                'icon' => null,
                'bg_image' => null,
                'button_text' => $isAr ? 'تواصل معنا' : 'CONTACT US',
                'button_link' => '/contact-us',
            ],
            [
                'key' => 'industrial',
                'tab_label' => $isAr ? 'الصناعة' : 'INDUSTRIAL',
                'title' => $isAr ? 'تمكين القدرات الصناعية' : 'Empowering Industrial Capabilities',
                'description' => $isAr
                    ? 'تطوير أسس صناعية قوية وبنية تحتية حديثة لتقديم مواد عالية الجودة وحلول تصنيع متطورة عبر المشاريع الإقليمية.'
                    : 'Developing robust industrial foundations and modern infrastructure to deliver high-quality materials and manufacturing solutions across regional projects.',
                'icon' => null,
                'bg_image' => null,
                'button_text' => $isAr ? 'تواصل معنا' : 'CONTACT US',
                'button_link' => '/contact-us',
            ],
            [
                'key' => 'investment',
                'tab_label' => $isAr ? 'الاستثمار' : 'INVESTMENT',
                'title' => $isAr ? 'خلق قيمة مستدامة' : 'Sustainable Value Creation',
                'description' => $isAr
                    ? 'تخصيص استراتيجي لرأس المال وأدوات استثمارية ديناميكية مصممة لتعظيم العوائد طويلة الأجل والقوة المالية والريادة السوقية.'
                    : 'Strategic capital allocation and dynamic investment vehicles engineered to maximize long-term returns, financial strength, and market leadership.',
                'icon' => null,
                'bg_image' => null,
                'button_text' => $isAr ? 'تواصل معنا' : 'CONTACT US',
                'button_link' => '/contact-us',
            ],
        ];
    }

    /**
     * Get FAQs to display on the home page based on the selected FAQ category.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFaqs()
    {
        $settings = json_decode($this->data, true) ?: [];
        $categoryId = $settings['faq_category_id'] ?? null;

        $query = Faq::where('is_active', 1)->orderBy('sort_order', 'asc');
        if (!empty($categoryId)) {
            $query->where('faq_category_id', $categoryId);
        }

        return $query->get();
    }
}
