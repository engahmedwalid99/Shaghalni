# الأمان ونمذجة التهديدات (SECURITY.md)

## 1. الإجراءات المنفّذة

### المصادقة والجلسات
- جلسات Laravel (`web` guard) مع CSRF على جميع طلبات التعديل، واستثناء مسارات `webhooks/*` فقط لأنها محمية بتواقيع خادمية.
- تجديد معرف الجلسة (`session()->regenerate()`) عند تسجيل الدخول.
- كوكيز `HttpOnly` و`SameSite=lax` وتشفير الجلسة (`SESSION_ENCRYPT=true`) وتفعيل `Secure` في الإنتاج عبر `.env`.
- قفل مؤقت للحساب بعد 5 محاولات دخول فاشلة لمدة 15 دقيقة، مع `throttle:login`.
- تحقق البريد الإلكتروني برمز OTP من 6 أرقام يُخزَّن كـ `HMAC-SHA256` مرتبط بـ `APP_KEY`، صالح 10 دقائق، حد أقصى 5 محاولات (يُثبّت عدّاد المحاولات خارج التراجع عن المعاملة)، ومهلة إعادة إرسال 60 ثانية.
- إعادة تعيين كلمة المرور برابط موقّع قصير العمر مرتبط ببصمة كلمة المرور الحالية (يبطل الرابط تلقائيًا بعد الاستخدام).
- جدول `user_sessions` لإدارة الأجهزة النشطة وإبطال الجلسات عند تغيير كلمة المرور أو البريد الإلكتروني أو الخروج من كل الأجهزة.
- فحص كلمات المرور المسرّبة (`Password::uncompromised()`) في بيئة الإنتاج.

### الصلاحيات ومنع IDOR
- سياسات (`Policies`) صريحة على `Project`, `Proposal`, `Deal`, `Conversation`, `Payment`, `MediaAsset`, `Withdrawal`, `KycVerification`.
- تقسيم صلاحيات المشرف عبر `admin.permission:*` (`review_projects`, `kyc`, `withdrawals`, `reports`, `users`, `payments`).
- Form Requests للتحقق الصارم وحماية Mass Assignment في جميع النماذج.
- تهريب Blade التلقائي للوقاية من XSS مع رؤوس CSP بـ `nonce`، و`X-Frame-Options: DENY`، و`X-Content-Type-Options: nosniff`، و`Referrer-Policy`، و`Permissions-Policy`، و`HSTS` في الإنتاج أو HTTPS.

### الأمان المالي والدفع (PCI & Escrow)
- لا تُجمع ولا تُمرَّر ولا تُخزَّن أي بيانات بطاقات بنكية في المنصة؛ جميع عمليات البطاقات تتم في صفحات Paymob/PayPal المستضافة.
- المبالغ تُحسب بأعداد صحيحة (`BIGINT` سنتات وقروش) عبر `App\ValueObjects\Money` دون `float`.
- Webhook Paymob يتحقق من `HMAC-SHA512` ويرفض التواقيع المزوّرة فورًا بـ `401` دون إدراجها في `payment_events` (لمنع هجمات تسميم `event_key`)، ثم يعالج الحدث idempotently عبر طابور `payments`.
- تحقق احتياطي عند Redirect بـ HMAC ومطابقة المبلغ والعملة والمرجع.
- حماية ضد سباق قبول عرضين لنفس المشروع عبر `DB::transaction` + `lockForUpdate` + قيد فريد `projects.accepted_proposal_id` + قيود فريدة في `deals` و`conversations`، مع استرداد أي دفعة متأخرة تلقائيًا لمحفظة العميل.
- جدول `ledger_entries` غير قابل للتعديل أو الحذف (`append-only`).
- تشفير بيانات حساب السحب (`encrypted` cast)، وقفل السحب لمدة 72 ساعة بعد تغيير كلمة المرور أو البريد أو بيانات السحب، وحد يومي للمراجعة المشددة، واشتراط توثيق الهوية.

### الملفات والخصوصية
- رفع مباشر عبر presigned URLs قصيرة العمر إلى تخزين خاص، وضغط وإزالة EXIF في المتصفح ثم إعادة فحص magic bytes وإزالة الميتاداتا في `ProcessMediaAssetJob`.
- عرض ملفات KYC الخاصة عبر روابط موقّتة قصيرة العمر (5 دقائق) مع تسجيل المشاهدة في `audit_logs`.
- فلتر منع التحايل (`AntiCircumventionFilter`) لرصد أرقام الهواتف (بما في ذلك الأرقام الهندية/العربية)، البريد الإلكتروني، حسابات التواصل، وطلب الدفع خارج المنصة، مع تحذير ثم حظر وتسجيل مخالفة.

## 2. ما يتطلب تفعيلًا في الإنتاج (متبقي تشغيلي)
- تفعيل مفاتيح Paymob وPayPal و`PAYMOB_HMAC_SECRET` و`PAYPAL_WEBHOOK_ID` وإيقاف `SHAGALNI_ALLOW_PAYMENT_SIMULATION=false`.
- ضبط `FILESYSTEM_DISK=s3` و`MEDIA_PRIVATE_DISK=s3` مع bucket خاص في Cloudflare R2 وتفعيل تشفير التخزين (SSE) وقواعد CORS ضيقة.
- تفعيل TLS/HTTPS، `SESSION_SECURE_COOKIE=true`، وجدار حماية / WAF مع Brotli/gzip على مستوى البروكسي (Cloudflare / Nginx / FrankenPHP).
- تشغيل Redis وHorizon وReverb وOctane على خوادم الإنتاج لينكس، وإجراء اختبار اختراق خارجي قبل الإطلاق التجاري.
- تشديد `script-src` في CSP بإزالة `'unsafe-eval'` إذا جرى استبدال Alpine.js بالبناء CSP-safe (`@alpinejs/csp`).
