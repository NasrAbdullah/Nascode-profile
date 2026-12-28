# NASCODE

موقع معرض أعمال وبرمجيات متكامل مبني بـ Laravel 13، ويضم واجهة عامة ولوحة إدارة ثنائية اللغة بالعربية والإنجليزية.

## روابط المشروع

- الموقع المباشر: https://nasrcode.wasmer.app
- معرض المشاريع: https://nasrcode.wasmer.app/projects
- المستودع: https://github.com/NasrAbdullah/Nascode-profile
- منصة النشر: Wasmer Edge

## المحتويات

- معرض تعريفي للخدمات والمهارات والمشاريع.
- نموذج اتصال يحفظ الرسائل ويرسل إشعاراً بالبريد.
- لوحة إدارة للمشاريع والأقسام والمهارات والخدمات والرسائل وروابط التواصل وإعدادات الموقع.
- دعم العربية والإنجليزية واتجاه RTL/LTR.
- وضع ليلي ونهاري.
- صفحات أخطاء مخصصة لحالات 403 و404 و419 و429 و500 و503.
- رفع صور للمشاريع وتخزينها في ملف public.
- نشر إلى Wasmer Edge مع Shared Volume للملفات.

## التقنيات

| الطبقة | التقنية |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Authentication | Laravel Fortify |
| Frontend | Blade, JavaScript, Tailwind CSS 4, Vite 8 |
| قاعدة البيانات | SQLite محلياً، MySQL/TiDB في الإنتاج |
| الاختبارات | PHPUnit 12 |
| النشر | Wasmer Edge |

## التشغيل محلياً

المتطلبات: PHP 8.3 أو أحدث، Composer 2، Node.js/npm، وقاعدة بيانات.

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

إعداد كامل وتشغيل سكربتات المشروع:

```powershell
composer run setup
```

لتشغيل Laravel وVite معاً:

```powershell
composer run dev
```

أو بشكل منفصل:

```powershell
php artisan serve
npm run dev
```

## متغيرات البيئة

القيم الأساسية:

```dotenv
APP_NAME=NASCODE
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_KEY=

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
```

معاملات الإدارة والبريد:

```dotenv
ADMIN_NAME=
ADMIN_EMAIL=
ADMIN_PASSWORD=
MAIL_RECEIVER=
```

لا ترفع مفاتيح التطبيق، كلمات قاعدة البيانات، أو كلمات حساب الأدمن إلى مستودع Git.

## البنية

```text
app/
  Data/                 بيانات الأدوات والتقنيات
  Http/Controllers/     منطق الصفحات العامة والإدارية
  Mail/                 نماذج إشعارات البريد
  Models/               نماذج Eloquent وعلاقاتها
  Providers/            إعدادات التطبيق وFortify

resources/
  css/                  أنماط الواجهة العامة والإدارة
  js/                   تحسينات JavaScript
  views/                واجهات Blade

database/
  migrations/           بنية قاعدة البيانات
  seeders/              بيانات أولية

routes/web.php
tests/Feature/
public/build/
```

## المسارات

### عامة

| المسار | الوظيفة |
|---|---|
| `/` | الصفحة الرئيسية |
| `/skills` | صفحة المهارات |
| `/projects` | معرض المشاريع |
| `/projects/{slug}` | تفاصيل مشروع |
| `/contact` | صفحة الاتصال |
| `POST /contact` | حفظ الرسالة وإرسال إشعار |

### إدارة

| المسار | الوظيفة |
|---|---|
| `/admin/dashboard` | لوحة التحكم |
| `/admin/projects` | إدارة المشاريع |
| `/admin/categories` | إدارة التصنيفات |
| `/admin/skills` | إدارة المهارات |
| `/admin/services` | إدارة الخدمات |
| `/admin/messages` | مركز الرسائل |
| `/admin/social-links` | روابط التواصل |
| `/admin/settings` | إعدادات الموقع |

جميع مسارات `/admin` محمية بـ `auth`. تسجيل الدخول يستخدم Laravel Fortify مع حد 5 محاولات للدخول في الدقيقة لكل حساب وعنوان IP.

## نماذج البيانات

### Project

- تصنيف تابع
- عنوان ووصف عربي وإنجليزي
- slug فريد
- صورة، رابط مشروع حي، رابط GitHub
- حالة المشروع
- مميز أو غير مميز
- منشور أو غير منشور
- ترتيب عرض
- مهارات مرتبطة عبر many-to-many

معرض المشاريع يعرض جميع المشاريع المسجلة، منشورة أو غير منشورة. صفحة التفاصيل تعرض أيضاً المشاريع بأي حالة نشر، وهي جزء من سياسة العرض الحالية للمشروع.

### نماذج أخرى

- `Category`: تصنيف ثنائي اللغة وحالة تفعيل ووصف.
- `Skill`: مهارة ثنائية اللغة وتصنيف وأيقونة ونسبة إتقان وتفعيل.
- `Service`: خدمة ثنائية اللغة وأيقونة وحالة تفعيل وترتيب.
- `Message`: بيانات الرسالة وحالة القراءة.
- `SocialLink`: المنصة والرابط والأيقونة والحالة والترتيب.
- `SiteSetting`: مفتاح إعداد وقيمته ومجموعته.

## الواجهة

- حفظ اللغة والخلفية في `localStorage`.
- العربية تستخدم RTL والإنجليزية تستخدم LTR.
- صفحة المشاريع تحتوي Hero ومشروعاً مميزاً وتصنيفات وترقيماً وبطاقات مشاريع.
- صفحة التفاصيل تحتوي القصة والتقنيات والبيانات والمشاريع ذات الصلة.
- CSS وJavaScript الخاصة بالمشاريع موجودة في `resources/css/pages/` و`resources/js/pages/projects.js`.

## لوحة الإدارة

- CRUD للمشاريع والأقسام والمهارات والخدمات.
- رفع وتعديل صور المشاريع.
- ربط المهارات بالمشاريع.
- إدارة حالة قراءة الرسائل وحذفها.
- إدارة روابط التواصل وإعدادات الموقع.
- تصنيفات وخدمات وروابط قابلة للتفعيل وترتيب العرض.

## تخزين الملفات

الصور تُخزن عبر disk باسم `public`.

مسارات Wasmer للملفات العامة:

```text
/app/storage/app/public
/app/public/storage
```

المسار `/storage/{path}` يتحقق من وجود الملف ويمنع مسارات traversal قبل الاستجابة به.

## الاختبارات

تشغيل جميع الاختبارات:

```powershell
php artisan test
```

تشغيل اختبارات المشاريع:

```powershell
php artisan test --filter=ProjectsPageTest
```

الاختبارات الحالية تتحقق من:

- نجاح الصفحة الرئيسية.
- ظهور المشاريع المنشورة وغير المنشورة في الأرشيف.
- وصول تفاصيل المسودات عبر slug.
- عرض صفحات الأخطاء المخصصة للحالات HTTP المختلفة.

تنسيق PHP:

```powershell
vendor/bin/pint --dirty --format agent
```

بناء واجهة الإنتاج:

```powershell
npm run build
```

## النشر على Wasmer

الملفات المرتبطة بالنشر:

```text
app.yaml
wasmer.toml
wasmer-router.php
public/build/
storage/certs/
```

الموقع المباشر:

- https://nasrcode.wasmer.app
- https://nasrcode.wasmer.app/projects

الإدارة: https://wasmer.io/apps/nasrabdullah/Nascode

خطوات النشر:

```powershell
php artisan test
npm run build
wasmer package publish --bump --wait=all --non-interactive
wasmer app deploy --path app.yaml --owner nasrabdullah --app-name Nascode --non-interactive
```

الإنتاج الحالي يستخدم:

- CDN Cache مفعل.
- `single_concurrency`.
- Shared Volume للصور والملفات.
- MySQL/TiDB كقاعدة بيانات.
- cookie للجلسات وarray للكاش وsync للمهام.

النسخة المنشورة الحالية للواجهة: `0.1.11`.

## التحسينات المنفذة في معرض المشاريع

- إعادة تصميم كاملة للمعرض وصفحة التفاصيل.
- إضافة Hero بصري ونمط معماري رقمي.
- إضافة مشروع مميز مستقل عن الأرشيف.
- تصنيف وترقيم صفحات المشاريع.
- بطاقات بترتيب أحجام متفاوتة.
- placeholder للصور وعدادات مشروع.
- تحميل صور lazy وتحسين alt.
- حالات المشروع بالعربية والإنجليزية.
- عرض جميع المشاريع المنشورة وغير المنشورة في الأرشيف.
- جعل تفاصيل جميع المشاريع المسجلة قابلة للوصول عبر slug.

## الإصلاحات السابقة والعمليات الموثقة

- إصلاح توجيه الصور على Wasmer public/storage.
- تحسين تسليم الصور والـcache.
- توثيق ونشر تطبيق Wasmer.
- إنشاء صفحات المحتوى والإدارة وأخطاء الموقع.
- إضافة عرض ثنائي اللغة وتحسين عناصر الواجهة.
- إضافة اختبارين لسلوك صفحة المشاريع والمسودات.

## سجل Git الرئيسي

- `14aaf0d`: إعادة تصميم معرض المشاريع وتحسين منطق العرض.
- `0a0f26d`: إظهار جميع المشاريع المنشورة وغير المنشورة.
- `a653bc2`: تثبيت Wasmer على إصدار 0.1.11.
- `5df77ef`: إصلاحات واجهة التذييل.

## الصيانة قبل كل إصدار

1. شغّل `php artisan test`.
2. شغّل `npm run build`.
3. راجع `git diff`.
4. حدّث رقم نسخة Wasmer.
5. ارفع commit إلى GitHub.
6. انشر الحزمة الجديدة على Wasmer.
7. تحقق من الصفحة الرئيسية وصفحة المشاريع وتفاصيل مشروع فعلي.

## توصيات مستقبلية

- نقل الأسرار إلى Wasmer Secrets بدلاً من ملفات الحزم.
- تدوير بيانات قاعدة البيانات وAPP_KEY إذا تم كشفها في تاريخ المستودع.
- إضافة factories واختبارات أقوى للمشروع.
- إضافة اختبارات للإدارة ورفع الملفات ونموذج الاتصال.
- توحيد سياسة المشاريع المنشورة وغير المنشورة في الواجهة والصفحة الرئيسية بوضوح.
