<?php

namespace App\Data;

class TechnologyTools
{
    
    public static function all(): array
    {
        $tools = [
            // Development Environment
            [
                'name_ar' => 'Visual Studio Code',
                'name_en' => 'Visual Studio Code',
                'category' => 'development',
                'icon' => 'fa-solid fa-code',
                'description_ar' => 'بيئة تطوير لكتابة وتنظيم الأكواد البرمجية.',
                'description_en' => 'A code editor for writing and organizing software.',
            ],
            [
                'name_ar' => 'Visual Studio',
                'name_en' => 'Visual Studio',
                'category' => 'development',
                'icon' => 'fa-brands fa-microsoft',
                'description_ar' => 'بيئة تطوير متكاملة لتطبيقات البرمجيات.',
                'description_en' => 'An integrated development environment.',
            ],
            [
                'name_ar' => 'XAMPP',
                'name_en' => 'XAMPP',
                'category' => 'development',
                'icon' => 'fa-solid fa-server',
                'description_ar' => 'تشغيل بيئة تطوير محلية لخوادم الويب وقواعد البيانات.',
                'description_en' => 'A local web server and database development environment.',
            ],
            [
                'name_ar' => 'Composer',
                'name_en' => 'Composer',
                'category' => 'development',
                'icon' => 'fa-solid fa-box-open',
                'description_ar' => 'إدارة مكتبات واعتماديات مشاريع PHP.',
                'description_en' => 'Dependency management for PHP projects.',
            ],
            [
                'name_ar' => 'Vite',
                'name_en' => 'Vite',
                'category' => 'development',
                'icon' => 'fa-solid fa-bolt',
                'description_ar' => 'أداة بناء وتشغيل أصول الواجهة الأمامية.',
                'description_en' => 'A frontend build and development tool.',
            ],
            [
                'name_ar' => 'Postman',
                'name_en' => 'Postman',
                'category' => 'development',
                'icon' => 'fa-solid fa-paper-plane',
                'description_ar' => 'اختبار واجهات API وإرسال الطلبات.',
                'description_en' => 'Testing APIs and sending HTTP requests.',
            ],

            // Cybersecurity & Networking
            [
                'name_ar' => 'Kali Linux',
                'name_en' => 'Kali Linux',
                'category' => 'security',
                'icon' => 'fa-brands fa-linux',
                'description_ar' => 'توزيعة لينكس مخصصة لاختبار الأمن السيبراني.',
                'description_en' => 'A Linux distribution for cybersecurity testing.',
            ],
            [
                'name_ar' => 'Ubuntu',
                'name_en' => 'Ubuntu',
                'category' => 'security',
                'icon' => 'fa-brands fa-ubuntu',
                'description_ar' => 'نظام تشغيل مبني على Linux.',
                'description_en' => 'A Linux-based operating system.',
            ],
            [
                'name_ar' => 'Nmap',
                'name_en' => 'Nmap',
                'category' => 'security',
                'icon' => 'fa-solid fa-network-wired',
                'description_ar' => 'استكشاف الشبكات وفحص المنافذ والخدمات.',
                'description_en' => 'Network discovery and port scanning.',
            ],
            [
                'name_ar' => 'Wireshark',
                'name_en' => 'Wireshark',
                'category' => 'security',
                'icon' => 'fa-solid fa-wave-square',
                'description_ar' => 'تحليل حركة مرور الشبكات والحزم.',
                'description_en' => 'Network protocol and packet analysis.',
            ],
            [
                'name_ar' => 'Cisco Networking',
                'name_en' => 'Cisco Networking',
                'category' => 'security',
                'icon' => 'fa-solid fa-network-wired',
                'description_ar' => 'تقنيات ومفاهيم الشبكات من Cisco.',
                'description_en' => 'Cisco networking technologies and concepts.',
            ],
            [
                'name_ar' => 'VMware',
                'name_en' => 'VMware',
                'category' => 'security',
                'icon' => 'fa-solid fa-desktop',
                'description_ar' => 'تشغيل الأنظمة الافتراضية وبيئات الاختبار.',
                'description_en' => 'Running virtual machines and test environments.',
            ],

            // Design & Productivity
            [
                'name_ar' => 'Adobe Photoshop',
                'name_en' => 'Adobe Photoshop',
                'category' => 'productivity',
                'icon' => 'fa-solid fa-image',
                'description_ar' => 'تحرير الصور والتصميم البصري.',
                'description_en' => 'Image editing and visual design.',
            ],
            [
                'name_ar' => 'Notion',
                'name_en' => 'Notion',
                'category' => 'productivity',
                'icon' => 'fa-solid fa-book',
                'description_ar' => 'تنظيم الملاحظات والمعرفة والمهام.',
                'description_en' => 'Organizing notes, knowledge, and tasks.',
            ],
            [
                'name_ar' => 'Trello',
                'name_en' => 'Trello',
                'category' => 'productivity',
                'icon' => 'fa-brands fa-trello',
                'description_ar' => 'إدارة المهام وتنظيم سير العمل.',
                'description_en' => 'Task management and workflow organization.',
            ],
            [
                'name_ar' => 'draw.io',
                'name_en' => 'draw.io',
                'category' => 'productivity',
                'icon' => 'fa-solid fa-diagram-project',
                'description_ar' => 'رسم المخططات والأنظمة وتدفقات العمل.',
                'description_en' => 'Creating diagrams and system workflows.',
            ],

            // Deployment
            [
                'name_ar' => 'Alwaysdata',
                'name_en' => 'Alwaysdata',
                'category' => 'deployment',
                'icon' => 'fa-solid fa-cloud',
                'description_ar' => 'استضافة ونشر تطبيقات الويب.',
                'description_en' => 'Web application hosting and deployment.',
            ],

            // Python & Automation
            [
                'name_ar' => 'python-telegram-bot',
                'name_en' => 'python-telegram-bot',
                'category' => 'python',
                'icon' => 'fa-brands fa-python',
                'description_ar' => 'مكتبة Python لبناء وإدارة بوتات Telegram.',
                'description_en' => 'A Python library for building Telegram bots.',
            ],
            [
                'name_ar' => 'python-dotenv',
                'name_en' => 'python-dotenv',
                'category' => 'python',
                'icon' => 'fa-solid fa-file-code',
                'description_ar' => 'تحميل إعدادات ومتغيرات البيئة من ملفات .env.',
                'description_en' => 'Loading environment variables from .env files.',
            ],
            [
                'name_ar' => 'BotFather',
                'name_en' => 'BotFather',
                'category' => 'python',
                'icon' => 'fa-brands fa-telegram',
                'description_ar' => 'إدارة وإنشاء بوتات Telegram.',
                'description_en' => 'Creating and managing Telegram bots.',
            ],

            // Security & Password Management
            [
                'name_ar' => 'Bitwarden',
                'name_en' => 'Bitwarden',
                'category' => 'security',
                'icon' => 'fa-solid fa-shield-halved',
                'description_ar' => 'إدارة كلمات المرور وتخزينها بشكل آمن.',
                'description_en' => 'Secure password storage and management.',
            ],
        ];

        // Local SVG logos
        $logos = [
            'Visual Studio Code' => 'vscode',
            'Visual Studio' => 'visualstudio',
            'Composer' => 'composer',
            'Vite' => 'vitejs',
            'Postman' => 'postman',
            'Kali Linux' => 'kalilinux',
            'Ubuntu' => 'ubuntu',
            'Adobe Photoshop' => 'photoshop',
            'Notion' => 'notion',
            'Trello' => 'trello',
        ];

        foreach ($tools as &$tool) {
            if (isset($logos[$tool['name_en']])) {
                $tool['logo'] = $logos[$tool['name_en']];
            }
        }

        unset($tool);

        return $tools;
    }

    public static function featured(): array
    {
        return array_slice(self::all(), 0, 6);
    }

    public static function categories(): array
    {
        return [
            'development' => [
                'name_ar' => 'برامج التطوير',
                'name_en' => 'Development Tools',
            ],
            'security' => [
                'name_ar' => 'الأمن السيبراني والشبكات',
                'name_en' => 'Cybersecurity & Networking',
            ],
            'productivity' => [
                'name_ar' => 'التصميم والإنتاجية',
                'name_en' => 'Design & Productivity',
            ],
            'deployment' => [
                'name_ar' => 'النشر والاستضافة',
                'name_en' => 'Deployment & Hosting',
            ],
            'python' => [
                'name_ar' => 'Python والأتمتة',
                'name_en' => 'Python & Automation',
            ],
        ];
    }
}
