# قائمة الإعداد للخدمات الخارجية والإنتاج (SETUP_CHECKLIST.md)

هذه الخدمات تعمل محليًا بأوضاع آمنة خلف متغيرات `.env`، وتحتاج إلى حسابات ومفاتيح حقيقية عند التفعيل في الإنتاج. لا تضع أي مفتاح سري داخل Git.

## 1. قاعدة البيانات وRedis (الإنتاج)
- [ ] MySQL 8 مع ترميز `utf8mb4_unicode_ci` وread replica اختيارية.
- [ ] Redis لتخزين الكاش والجلسات والطوابير والأقفال الذرية.
- [ ] ضبط `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`, `SESSION_SECURE_COOKIE=true`.

## 2. Laravel Horizon وOctane (لينكس / الإنتاج)
- [ ] تفعيل إضافات PHP: `ext-pcntl`, `ext-posix`, `ext-redis`, `ext-gd` (أو `imagick`).
- [ ] تثبيت Horizon: `composer require laravel/horizon` وتشغيله عبر Supervisor (`php artisan horizon`).
- [ ] تثبيت Octane مع FrankenPHP أو Swoole: `composer require laravel/octane && php artisan octane:install`.
- [ ] ضبط طوابير Horizon: `payments`, `broadcasts`, `emails`, `media`, `notifications`, `default`.

## 3. Laravel Reverb (الوقت الحقيقي)
- [ ] ضبط `BROADCAST_CONNECTION=reverb`.
- [ ] تعبئة `REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET`, `REVERB_HOST`, `REVERB_PORT`, `REVERB_SCHEME`.
- [ ] تشغيل خادم Reverb عبر Supervisor (`php artisan reverb:start --host=0.0.0.0 --port=8080`) وتمرير WebSocket عبر proxy TLS.

## 4. التخزين الخاص Cloudflare R2 / S3
- [ ] إنشاء bucket خاص (`private`) بدون صلاحية قراءة عامة.
- [ ] تفعيل CORS للسماح بـ `PUT` من نطاق الموقع فقط لروابط الرفع الموقّتة.
- [ ] ضبط `FILESYSTEM_DISK=s3`, `MEDIA_PRIVATE_DISK=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION=auto`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT=true`.

## 5. Google OAuth
- [ ] إنشاء OAuth 2.0 Client في Google Cloud Console.
- [ ] إضافة Callback URL: `https://<domain>/auth/google/callback`.
- [ ] ضبط `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`.

## 6. Paymob (الدفع المحلي — مصر)
- [ ] تفعيل حساب Paymob وإنشاء Integration IDs للبطاقات (Visa/Mastercard/Meeza) والمحافظ الإلكترونية إن فُعِّلت.
- [ ] ضبط `PAYMOB_ENABLED=true`, `PAYMOB_SECRET_KEY`, `PAYMOB_PUBLIC_KEY`, `PAYMOB_HMAC_SECRET`, `PAYMOB_INTEGRATION_IDS`, `PAYMOB_BASE_URL`.
- [ ] ضبط رابط Webhook في لوحة Paymob: `https://<domain>/webhooks/paymob`.
- [ ] ضبط رابط Redirect في التكامل: `https://<domain>/payments/paymob/callback`.
- [ ] ضبط سعر الصرف `SHAGALNI_EGP_RATE_PIASTERS` (مثال: `5000` يعني 50.00 ج.م لكل دولار).

## 7. PayPal (الدفع الدولي)
- [ ] إنشاء تطبيق REST API في PayPal Developer Dashboard.
- [ ] ضبط `PAYPAL_ENABLED=true`, `PAYPAL_MODE=live`, `PAYPAL_CLIENT_ID`, `PAYPAL_CLIENT_SECRET`, `PAYPAL_WEBHOOK_ID`.
- [ ] ضبط رابط Webhook: `https://<domain>/webhooks/paypal`.

## 8. البريد الإلكتروني (SMTP / Resend / Postmark)
- [ ] ضبط `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME="شغلني"`.
- [ ] إعداد SPF وDKIM وDMARC لنطاق الإرسال.

## 9. النشر على Railway
- [ ] ضبط `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`.
- [ ] توليد `APP_KEY` جديد.
- [ ] خدمات منفصلة: Web (Octane), Queue Worker (`horizon` أو `queue:work --queue=payments,broadcasts,emails,media,notifications,default`), Scheduler (`schedule:work`), Reverb, MySQL, Redis.
- [ ] تشغيل `php artisan migrate --force` و`php artisan config:cache && php artisan route:cache && php artisan view:cache`.
