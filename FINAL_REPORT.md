# التقرير النهائي — منصة شغلني (Shagalni)

## 1. ما تم بناؤه
تطبيق Laravel 13 واحد متكامل بالعربية الفصحى (`RTL`) وثيم داكن مع لون أخضر قابل للتعديل من [config/shagalni.php](config/shagalni.php)، بواجهة Blade + Alpine.js + Tailwind CSS v4 (بدون SPA وبدون React/Vue وبدون Livewire):
- **الأساس والمصادقة**: تسجيل، دخول مع قفل مؤقت بعد 5 محاولات، Google OAuth (خلف env)، تحقق البريد برمز OTP من 6 أرقام (`HMAC-SHA256`، 10 دقائق، 5 محاولات، مهلة إعادة إرسال 60 ثانية)، إعادة تعيين كلمة المرور برابط موقّع، إدارة الأجهزة والجلسات، تبديل الدور عميل/مستقل، ورؤوس أمان (`CSP` مع nonce، `X-Frame-Options`، `nosniff`، `HSTS` في الإنتاج/HTTPS).
- **المشاريع والعروض والملفات العامة**: دورة حياة كاملة للمشروع مع مراجعة الإدارة، فلاتر وبحث وترقيم `cursor`، عروض مجانية مع تخزين نسبة العمولة وصافي الربح وتعديل خلال 15 دقيقة ورفض مع إمكانية القبول لاحقًا، ملفات المستقلين والعملاء العامة، التقييمات، وفلتر منع التحايل (`AntiCircumventionFilter`).
- **الدفع والاحتجاز والمحفظة**: `App\ValueObjects\Money` بأعداد صحيحة دون `float`، تكامل Paymob (Intention API + HMAC-SHA512) وPayPal (Orders v2 Capture) والدفع من المحفظة، Webhook idempotent يرفض التوقيع المزوّر بـ `401` دون إدراجه في `payment_events`، منع سباق قبول عرضين بقفل `lockForUpdate` وقيود فريدة مع استرداد تلقائي للدفعة المتأخرة، سجل `ledger_entries` غير قابل للتعديل أو الحذف (`append-only`)، تحرير الأرباح المعلّقة بعد 14 يوم عمل (دون الجمعة والسبت)، وسحب محمي بتشفير الحساب وقفل 72 ساعة والحد اليومي وتوثيق الهوية.
- **الصفقة والدردشة اللحظية والإشعارات**: `deals` بالحالات `active/completed/cancelled` وطلبات التسليم/الإلغاء في `pending_action`، رسائل نظام، بث عبر Reverb/Echo مع استدراك `after=<id>`، مرفقات مباشرة، إبلاغ، إشعارات، وقوالب بريد عربية RTL.
- **الإعدادات وتوثيق الهوية والصفحات ولوحة الأدمن**: رفع مباشر لصور الهوية (إزالة EXIF في المتصفح + فحص magic bytes في `ProcessMediaAssetJob` + روابط عرض موقّتة مسجّلة في `audit_logs`)، جميع الصفحات التعريفية بمحتوى عربي كامل، ولوحة أدمن بأقسام صلاحيات (`review_projects`, `kyc`, `withdrawals`, `reports`, `users`, `payments`).

## 2. نتائج الاختبارات والفحوصات الفعلية
- **المسارات المسجّلة**: `111` مسارًا (`php artisan route:list --except-vendor`).
- **Pest**: `29/29` اختبارًا ناجحًا (`136` assertion خلال `4.52s`) تشمل:
  - دقة المال والعمولة وتحويل الجنيه، حساب 14 يوم عمل بدون الجمعة والسبت، وفلتر منع التحايل.
  - التسجيل وOTP (مع تثبيت عدّاد المحاولات خارج التراجع) ومهلة 60 ثانية، قفل الدخول بعد 5 محاولات، إعادة تعيين كلمة المرور وتفعيل قفل السحب 72 ساعة، ورؤوس الأمان.
  - نشر المشروع ومراجعته ومنع الوصول غير المصرح، تقديم العرض وتعديله ورفضه.
  - Webhook Paymob بـ HMAC-SHA512 ورفض التواقيع المزوّرة، منع سباق قبول عرضين واسترداد الدفعة الثانية، عدم قابلية تعديل/حذف `ledger_entries`، تحرير الأرباح، حدود السحب وقفل 72 ساعة، واسترداد الإلغاء المتفق عليه.
  - جميع الصفحات العامة (11 صفحة HTML بـ RTL + `/health/ready` JSON)، الدردشة ومنع IDOR ومنع التحايل والاستدراك، وصلاحيات أقسام الأدمن.
- **Laravel Pint**: `passed` بدون أي ملاحظات.
- **Larastan (PHPStan level 5 + `parseModelCastsMethod: true` + `checkOctaneCompatibility: true`)**: أظهر `70` ملاحظة نوعية ناتجة عن غياب توثيق `@return BelongsTo<Model, $this>` لعلاقات Eloquent (لم تظهر أخطاء تشغيلية أو ثغرات منطقية في الأجزاء المفحوصة).
- **بناء Vite الإنتاجي (`npm run build`)**: اكتمل خلال `1.17s`:
  - `app-qBLKP9Lp.js`: `61.41 kB` (gzip `21.84 kB`) — أقل بكثير من الحد `250 kB`.
  - `app-vmJ_aZSL.css`: `79.29 kB` (gzip `13.18 kB`).
  - `echo-gevYEeHw.js`: `31.80 kB` (gzip `8.13 kB`) و`pusher-CvoZ9QYd.js`: `60.57 kB` (gzip `17.93 kB`) — محمّلة كسولًا فقط في صفحات الدردشة.
  - خطوط `IBM Plex Sans Arabic` (400/500/600/700) محلية بالكامل داخل البناء.

## 3. سبب خطأ الهجرة على MySQL (`Capston_project`)
قاعدة البيانات المحلية `Capston_project` (MariaDB 10.11.16) تحتوي على **7 جداول من النموذج الأولي القديم** (`users: 1`, `categories: 0`, `contact_messages: 0`, `migrations: 6`, `password_reset_tokens: 0`, `projects: 0`, `proposals: 0`). لذلك فشل `php artisan migrate` بوجود عمود `role` مسبقًا في `users`، وفشل الاستعلام لغياب عمود `slug` في جدول `projects` القديم.
تم إضافة هجرة [2026_01_02_000000_create_framework_tables.php](database/migrations/2026_01_02_000000_create_framework_tables.php) لإنشاء `sessions` و`cache` و`cache_locks` و`jobs` و`job_batches` و`failed_jobs` لأنها لم تكن موجودة في `0001_01_01_000000_create_users_table.php`.

**المطلوب منك (أمر مدمّر لم أنفذه تلقائيًا لوجود صف واحد في `users`):**
إما إنشاء قاعدة MySQL جديدة وتوجيه `DB_DATABASE` إليها ثم تشغيل `php artisan migrate --seed`، أو بعد موافقتك تشغيل:
```bash
php artisan migrate:fresh --seed
```

## 4. ما تبقى للإنتاج / القياسات
- **خدمات خارجية (مفصلة في `SETUP_CHECKLIST.md`)**: Paymob، PayPal، Cloudflare R2، Google OAuth، Redis/Horizon، Reverb، Octane، SMTP/Resend.
- **القياسات غير المنفذة محليًا**: Lighthouse وk6 وTTFB/LCP الحقيقي تحت حمل الإنتاج (لم يتم الادعاء بأي أرقام غير مقاسة).
- **تحسينات لاحقة موصى بها**: إضافة توثيق `@return` عام لعلاقات Eloquent للوصول إلى 0 ملاحظات في Larastan، واستخدام `@alpinejs/csp` لإزالة `'unsafe-eval'` من CSP، وتثبيت Horizon وOctane على خادم لينكس بـ PHP 8.4 وامتدادات `pcntl`/`posix`/`redis`/`gd`.
