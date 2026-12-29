# شغلني (Shagalni) — اعمل بثقة

منصة عمل حر عربية (RTL) بنظام المشاريع والعروض والصفقات المضمونة ماليًا (Escrow)، مبنية كتطبيق Laravel 13 واحد سريع وآمن بواجهة Blade + Alpine.js + Tailwind CSS v4 (بدون SPA وبدون React/Vue).

## المميزات الأساسية
- نظام مشاريع صافٍ: نشر مشروع مجانًا ← مراجعة إدارة ← تقديم عروض مجانية مع حساب العمولة وصافي الربح ← قبول عرض بالدفع في الضمان.
- بوابات الدفع: Paymob (Intention API + HMAC-SHA512) وPayPal (Orders v2 Capture) + الدفع من رصيد المحفظة + وضع محاكاة محلي آمن معطّل في الإنتاج.
- سجل مالي غير قابل للتعديل (`ledger_entries`)، أرباح معلّقة تُحرَّر تلقائيًا بعد 14 يوم عمل (دون الجمعة والسبت)، سحب محمي بتوثيق الهوية وقفل 72 ساعة وحد يومي.
- دردشة لحظية للصفقة (Reverb/Echo + Alpine.js + استدراك `after=<id>`) مع لوحة تسليم وإلغاء وتقييم وبلاغات ومرفقات خاصة.
- رفع مباشر لصور توثيق الهوية والمرفقات عبر presigned URLs مع إزالة EXIF وفحص magic bytes وروابط عرض موقّتة.
- مصادقة كاملة: تسجيل، دخول مع قفل مؤقت، Google OAuth، رمز تحقق OTP من 6 أرقام، إعادة تعيين كلمة المرور برابط موقّع، إدارة الأجهزة والجلسات، وتبديل الدور عميل/مستقل.
- لوحة إدارة متكاملة بأقسام صلاحيات مستقلة.

## المتطلبات والتشغيل المحلي (Windows / Linux)
- PHP 8.3+ (ويوصى بـ PHP 8.4 في الإنتاج) مع إضافات `pdo_mysql`/`pdo_sqlite`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip`, `bcmath`.
- Composer 2.x، Node.js 20+، وnpm.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

> **ملاحظة لنظام Windows محليًا:** اجعل `CACHE_STORE=database` و`SESSION_DRIVER=database` و`QUEUE_CONNECTION=database` و`FILESYSTEM_DISK=local` في `.env`.

### تشغيل الهجرات والبيانات التجريبية
على قاعدة بيانات جديدة ونظيفة (أو بعد أخذ نسخة احتياطية وتفريغ الجداول القديمة إن وُجدت):

```bash
php artisan migrate --seed
```

حسابات تجريبية (للتطوير فقط):
- المشرف: `admin@shagalni.local` / `ShagalniAdmin2026!`
- العميل: `client@shagalni.local` / `ClientPass2026!` (محفظة مشحونة تجريبيًا `$1,500`)
- المستقل: `omar@shagalni.local` / `FreelancerPass2026!`

### تشغيل التطبيق محليًا
```bash
php artisan serve
php artisan queue:work --queue=payments,broadcasts,emails,media,notifications,default
php artisan schedule:work
```

### الاختبارات وجودة الكود
```bash
vendor/bin/pest --compact
vendor/bin/pint --dirty --format agent
vendor/bin/phpstan analyse --memory-limit=512M
```

## النشر على Railway (الإنتاج)
راجع `SETUP_CHECKLIST.md` لقائمة المتغيرات المطلوبة للخدمات الخارجية.

1. أنشئ مشروع Railway وأضف خدمات: **MySQL 8** و**Redis**.
2. اضبط متغيرات البيئة:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`
   - `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`, `SESSION_SECURE_COOKIE=true`
   - `SHAGALNI_ALLOW_PAYMENT_SIMULATION=false`
   - `BROADCAST_CONNECTION=reverb` ومفاتيح Reverb
   - `FILESYSTEM_DISK=s3`, `MEDIA_PRIVATE_DISK=s3` ومفاتيح Cloudflare R2
   - مفاتيح Paymob وPayPal وGoogle OAuth والبريد الإلكتروني.
3. الخدمات الموصى بفصلها داخل Railway:
   - **Web**: تثبيت وتشغيل Laravel Octane (FrankenPHP أو Swoole) بعد تفعيل الامتدادات.
   - **Worker**: `php artisan horizon` (أو `php artisan queue:work redis --queue=payments,broadcasts,emails,media,notifications,default --sleep=1 --tries=3`).
   - **Scheduler**: `php artisan schedule:work`.
   - **Reverb**: `php artisan reverb:start --host=0.0.0.0 --port=8080`.
4. أوامر النشر:
```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## تخصيص الهوية والألوان
من ملف واحد فقط: `config/shagalni.php` (أو عبر متغيرات `SHAGALNI_*` في `.env`) لتغيير الاسم، الشعار النصي، اللون الأساسي، الألوان الداكنة، العمولة، وسعر الصرف.
