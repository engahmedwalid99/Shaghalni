# معمارية منصة شغلني (Shagalni)

## 1. النظرة العامة
منصة عمل حر عربية (RTL) بنظام المشاريع فقط (مشاريع ← عروض ← صفقات)، مبنية كتطبيق Laravel 13 واحد متكامل بدون أي SPA منفصل.

- **العلامة التجارية**: `config/shagalni.php` مصدر وحيد للاسم، الشعار النصي ("اعمل بثقة")، الألوان، العمولة، سعر الصرف، حدود السحب، مدة الحجز، والطوابير.
- **الواجهة**: Blade + Blade Components + Alpine.js + Tailwind CSS v4 عبر Vite + خط IBM Plex Sans Arabic محلي عبر `@fontsource/ibm-plex-sans-arabic` (preload + `font-display: swap`).
- **الخلفية**: طبقة Actions/Services مستقلة عن Controllers لتسهيل إضافة JSON API عبر Sanctum لاحقًا لتطبيقات الموبايل.
- **المال**: `App\ValueObjects\Money` بأعداد صحيحة (USD cents / EGP piasters) بدون استخدام `float` نهائيًا.
- **الزمن الحقيقي**: Laravel Reverb + Echo عبر قنوات خاصة مصادَق عليها بالجلسة.
- **الإنتاج**: PHP 8.4 + Laravel Octane (FrankenPHP/Swoole) + MySQL 8 + Redis (كاش/جلسات/طوابير) + Laravel Horizon + Cloudflare R2 (S3 خاص).
- **محليًا على ويندوز**: يدعم التبديل عبر `.env` إلى `database` للكاش والجلسات والطوابير و`local` للتخزين و`log` للبث والبريد.

## 2. الطبقات المعمارية
- `app/Enums`: حالات المستخدم، الأدوار، صلاحيات الأدمن، المشاريع، العروض، الصفقات، المدفوعات، أحداث الدفع، قيود السجل المالي، السحوبات، التوثيق، البلاغات، الوسائط.
- `app/ValueObjects`: `Money` للتعامل الدقيق مع السنتات والعمولة والتحويل للجنيه المصري.
- `app/Services`:
  - `SettingsService`: إعدادات المنصة المخزنة في `app_settings` مع كاش وإبطال دقيق.
  - `BusinessDayCalculator`: حساب 14 يوم عمل دون الجمعة والسبت.
  - `AntiCircumventionFilter`: كشف ومنع الهواتف والبريد والحسابات الاجتماعية وطلب الدفع خارج المنصة مع تحذير ثم حظر وتسجيل مخالفة.
  - `AuditLogger`: تسجيل كل عملية مالية وإدارية وأمنية في `audit_logs`.
  - `PaymentGateways\PaymobGateway`: Intention API + HMAC-SHA512 للـ webhook والـ redirect.
  - `PaymentGateways\PayPalGateway`: Orders API v2 + capture والتحقق من المبلغ والحالة من الخادم.
  - `MediaStorageService`: توليد presigned upload URLs وsigned download URLs قصيرة العمر وتنظيف EXIF وفحص magic bytes.
  - `CacheInvalidator`: إبطال مفاتيح الكاش المستهدفة للصفحات العامة والإعدادات والإحصاءات.
  - `SecurityHeadersService`: توليد CSP صارم مع nonce ورؤوس الأمان.
- `app/Actions`:
  - `Auth`: تسجيل، تسجيل دخول، Google OAuth، إصدار وتحقق OTP (6 أرقام/10 دقائق/5 محاولات/60 ثانية)، إعادة تعيين كلمة المرور، تسجيل الخروج من كل الأجهزة أو جهاز واحد، تبديل الدور.
  - `Projects`: إنشاء، تعديل، تغيير حالة، مراجعة أدمن (قبول/رفض مع سبب).
  - `Proposals`: تقديم عرض مع حساب وتخزين العمولة والصافي، تعديل خلال 15 دقيقة، رفض.
  - `Payments`: بدء دفع قبول عرض، بدء شحن محفظة، تأكيد webhook idempotent، تأكيد redirect احتياطي، تسوية دفع PayPal.
  - `Deals`: إنشاء صفقة عند الدفع الناجح، طلب تسليم، تأكيد استلام وتحرير للمعلّق، طلب تعديلات، طلب إلغاء، قبول إلغاء واسترداد لرصيد العميل، رفض إلغاء، سحب طلب.
  - `Wallet`: إنشاء قيد ledger غير قابل للتعديل، تحرير الأرباح المعلّقة، طلب سحب مع حجز فوري وفحص فترة التبريد والحد اليومي وتوثيق الهوية، مراجعة الأدمن (موافقة/تحويل/رفض وإرجاع).
  - `Chat`: إرسال رسالة مع فلترة ومنع التحايل، تعليم كمقروء، استدراك بعد `after=<id>`، رسالة نظام، إبلاغ.
  - `Media`: بدء رفع مباشر، تأكيد الرفع وإطلاق job المعالجة، توليد رابط عرض موقّت مع سجل تدقيق.
  - `Kyc`: تقديم طلب توثيق، مراجعة أدمن (قبول ومنح شارة موثّق / رفض مع السبب).
  - `Reviews`: إنشاء تقييم بعد الاكتمال وإعادة حساب متوسطات التقييم والشارات.
- `app/Http/Controllers`: رفيعة جدًا، تستدعي Policies وForm Requests وActions.
- `app/Policies`: صلاحيات لكل مورد (منع IDOR بالكامل).
- `app/Jobs`: idempotent مع backoff وtries وfailed_jobs.

## 3. نموذج البيانات والفهارس الأساسية

| الجدول | الغرض | الأعمدة والمفاتيح والقيود الهامة |
| --- | --- | --- |
| `users` | الحسابات والأدوار والملفات | `email` unique، `google_id` unique، `role`، `admin_permissions` json، `is_active`، `is_verified`، `is_top_rated`، `hourly_rate_cents`، `rating_avg_x100`، `client_rating_avg_x100`، `payout_details_encrypted`، `security_cooldown_until`، `locked_until` |
| `user_sessions` | الأجهزة والجلسات | `session_id` unique، `user_id` FK، `ip_address`، `user_agent`، `device_label`، `revoked_at` |
| `email_verification_codes` | OTP للتحقق وتغيير البريد | `code_hash`، `purpose`، `attempts`، `expires_at`، `consumed_at`، `sent_at` |
| `skills` / `skill_user` | المهارات وربط المستقلين | `slug` unique، فهرس `(skill_id, user_id)` |
| `projects` | المشاريع | `client_id` FK، `budget_min_cents`، `budget_max_cents`، `experience_level`، `status`، `accepted_proposal_id` UNIQUE، فهارس `(status, published_at, id)` و`(status, experience_level, budget_min_cents, budget_max_cents)`، `fulltext(title, description)` في MySQL |
| `project_skill` | مهارات المشروع | PK `(project_id, skill_id)`، فهرس `(skill_id, project_id)` |
| `proposals` | العروض | UNIQUE `(project_id, freelancer_id)`، `amount_cents`، `commission_rate_bps`، `commission_cents`، `net_amount_cents`، `editable_until`، `status` |
| `wallets` | أرصدة المستخدمين | `user_id` UNIQUE، `available_cents`، `pending_cents`، `held_withdrawal_cents`، `total_earned_cents`، `total_withdrawn_cents`، `total_deposited_cents` |
| `payments` | مدفوعات Escrow والشحن | `reference` UNIQUE، `idempotency_key` UNIQUE، `gateway`، `purpose`، `amount_usd_cents`، `currency_charged`، `exchange_rate_piasters`، `amount_charged_minor`، `status` |
| `payment_events` | أحداث Webhooks | UNIQUE `(gateway, event_key)`، `signature_valid`، `status`، `payload` |
| `ledger_entries` | سجل مالي append-only | `idempotency_key` UNIQUE، `type`، `direction`، `amount_cents`، `balance_bucket`، `status`، `available_at`، `reversal_of_id` |
| `deals` | الصفقات | `project_id` UNIQUE، `proposal_id` UNIQUE، `payment_id` UNIQUE، `status` (active/completed/cancelled)، `pending_action` (delivery/cancel)، `pending_by`، `pending_at` |
| `conversations` | محادثات الصفقات | `deal_id` UNIQUE، مؤشرات القراءة، عدّادات غير المقروء |
| `messages` | رسائل المحادثة | فهرس `(conversation_id, id)` للـ cursor و`after=<id>` |
| `media_assets` | الملفات الخاصة والعامة | `path` UNIQUE، `purpose`، `declared_mime`، `detected_mime`، `sha256`، `status`، `is_private`، `retain_until` |
| `kyc_verifications` | طلبات توثيق الهوية | صور أمامية وخلفية وسيلفي مرتبطة بـ `media_assets`، `status`، `reviewed_by`، `retention_delete_at` |
| `withdrawals` | طلبات السحب | `reference` UNIQUE، `idempotency_key` UNIQUE، `amount_cents`، `account_details_encrypted`، `status`، `requires_enhanced_review` |
| `reviews` | تقييمات الصفقات | UNIQUE `(deal_id, reviewer_id)`، `role_reviewed`، `rating` 1..5 |
| `reports` | البلاغات | `conversation_id` FK، `message_id` FK، `reason`، `status` |
| `contact_messages` | رسائل تواصل معنا | `name`، `email`، `subject`، `message`، `is_read` |
| `notifications` | إشعارات قاعدة البيانات | Laravel notifications (UUID PK) |
| `audit_logs` | سجل التدقيق الأمني والمالي | append-only، فهارس `(target_type, target_id, created_at)` و`(actor_id, created_at)` |
| `violations` | مخالفات منع التحايل | `user_id`، `context`، `detected_types`، `severity`، `excerpt_masked` |
| `app_settings` | الإعدادات الديناميكية | `key` PK، `value` |

## 4. دورات الحالة (State Machines)
- **المشروع**: `pending_review` → `open` → `in_progress` → `completed` | `rejected` | `cancelled` | `closed`.
- **العرض**: `pending` → `rejected` | `accepted` (ويمكن قبول عرض مرفوض لاحقًا طالما المشروع `open` ولم يُقبل غيره).
- **الدفعة**: `pending` → `paid` | `failed` | `refunded`.
- **الصفقة**: مخزنة فقط كـ `active` | `completed` | `cancelled`. طلبات التسليم والإلغاء تُخزن في `pending_action` (`delivery` | `cancel`) مع `pending_by` و`pending_at`.
- **طلب السحب**: `pending_review` → `approved` → `transferred` | `rejected`.
- **توثيق الهوية**: `pending` → `approved` | `rejected`.

## 5. الطوابير (Horizon / Queue)
| الطابور | المهام |
| --- | --- |
| `payments` | معالجة `ProcessPaymentEventJob`، مطابقة الدفع، تحرير الأرباح المجدول `ReleasePendingEarningsJob` |
| `broadcasts` | بث رسائل الدردشة ومؤشرات الكتابة وتحديثات حالة الصفقة والإشعارات اللحظية |
| `emails` | OTP، إعادة تعيين كلمة المرور، إشعارات المعاملات المهمة |
| `media` | `ProcessMediaAssetJob` (فحص magic bytes، إزالة الميتاداتا، إنشاء مصغّرة إن توفرت GD/Imagick، تحديث الحالة) |
| `notifications` | توزيع الإشعارات حسب تفضيلات كل مستخدم |
| `default` | تنظيف الملفات المنتهية احتفاظها، إعادة حساب الشارات، فحص عدم الاتساق المالي |

## 6. الأحداث والقنوات اللحظية
- قنوات خاصة مصادَق عليها بالجلسة:
  - `user.{id}`: إشعارات المستخدم وتحديث عدّاد غير المقروء وتحديث الرصيد.
  - `conversation.{id}`: رسائل الصفقة الجديدة، تسليم وقراءة الرسائل، مؤشر الكتابة (whisper)، تحديث لوحة الصفقة.
- أحداث Broadcastable:
  - `MessageSent`, `MessageRead`, `DealStateUpdated`, `UserNotificationCreated`.

## 7. جاهزية التوسع الأفقي
- تطبيق stateless: الجلسات والكاش والطوابير على Redis في الإنتاج.
- قراءة وفصل read/write عبر إعداد MySQL read replica الموثق في `config/database.php`.
- نقاط فحص: `/up` (liveness) و`/health/ready` (فحص قاعدة البيانات والكاش).
- دعم إيقاف آمن للعمال (`horizon:terminate`, `queue:restart`).
