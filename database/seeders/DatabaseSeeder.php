<?php

namespace Database\Seeders;

use App\Enums\ExperienceLevel;
use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Skill;
use App\Models\User;
use App\Models\Wallet;
use App\ValueObjects\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AssessmentSeeder::class);

        $skillsData = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'group' => 'برمجة وتطوير'],
            ['name' => 'PHP', 'slug' => 'php', 'group' => 'برمجة وتطوير'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'group' => 'برمجة وتطوير'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css', 'group' => 'برمجة وتطوير'],
            ['name' => 'Flutter', 'slug' => 'flutter', 'group' => 'تطبيقات الجوال'],
            ['name' => 'تصميم UI/UX', 'slug' => 'ui-ux-design', 'group' => 'تصميم'],
            ['name' => 'تصميم الهوية البصرية', 'slug' => 'brand-identity', 'group' => 'تصميم'],
            ['name' => 'كتابة المحتوى العربي', 'slug' => 'arabic-copywriting', 'group' => 'محتوى وترجمة'],
            ['name' => 'الترجمة الاحترافية', 'slug' => 'translation', 'group' => 'محتوى وترجمة'],
            ['name' => 'تحسين محركات البحث SEO', 'slug' => 'seo', 'group' => 'تسويق'],
            ['name' => 'إدارة الحملات الإعلانية', 'slug' => 'paid-ads', 'group' => 'تسويق'],
            ['name' => 'أمن المعلومات', 'slug' => 'cybersecurity', 'group' => 'برمجة وتطوير'],
            ['name' => 'إدارة الخوادم DevOps', 'slug' => 'devops', 'group' => 'برمجة وتطوير'],
            ['name' => 'تحليل البيانات', 'slug' => 'data-analysis', 'group' => 'بيانات'],
        ];

        $skills = collect($skillsData)->mapWithKeys(function (array $row): array {
            $skill = Skill::query()->firstOrCreate(['slug' => $row['slug']], $row);

            return [$row['slug'] => $skill];
        });

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@shagalni.local'],
            [
                'name' => 'مشرف شغلني',
                'username' => 'admin-shagalni',
                'email_verified_at' => now(),
                'password' => Hash::make('ShagalniAdmin2026!'),
                'role' => UserRole::Admin,
                'admin_permissions' => ['*'],
                'is_active' => true,
                'is_verified' => true,
            ],
        );
        Wallet::query()->firstOrCreate(['user_id' => $admin->id]);

        $client = User::query()->firstOrCreate(
            ['email' => 'client@shagalni.local'],
            [
                'name' => 'أحمد المنصوري',
                'username' => 'ahmed-mansoury',
                'email_verified_at' => now(),
                'password' => Hash::make('ClientPass2026!'),
                'role' => UserRole::Client,
                'nationality' => 'مصر',
                'title' => 'مؤسس شركة تقنية',
                'bio' => 'أدير عدة منتجات رقمية وأبحث باستمرار عن مستقلين محترفين لتنفيذ مشاريع واضحة النطاق.',
                'is_active' => true,
                'is_verified' => true,
                'client_rating_avg_x100' => 490,
                'client_rating_count' => 7,
            ],
        );
        Wallet::query()->firstOrCreate(
            ['user_id' => $client->id],
            ['available_cents' => 150000, 'total_deposited_cents' => 150000],
        );

        $freelancers = [
            [
                'email' => 'omar@shagalni.local',
                'name' => 'عمر الشافعي',
                'username' => 'omar-shafei',
                'title' => 'مهندس Laravel وبنى تحتية عالية الأداء',
                'nationality' => 'مصر',
                'hourly_rate_cents' => 3500,
                'is_verified' => true,
                'is_top_rated' => true,
                'rating_avg_x100' => 495,
                'rating_count' => 24,
                'completed_deals_count' => 28,
                'bio' => 'خبرة تتجاوز 7 سنوات في بناء تطبيقات Laravel وMySQL وRedis وأنظمة الدفع الإلكتروني بأعلى معايير الأمان والسرعة.',
                'skills' => ['laravel', 'php', 'mysql', 'devops'],
            ],
            [
                'email' => 'sara@shagalni.local',
                'name' => 'سارة الحربي',
                'username' => 'sara-harbi',
                'title' => 'مصممة واجهات وتجربة مستخدم عربية UI/UX',
                'nationality' => 'السعودية',
                'hourly_rate_cents' => 4000,
                'is_verified' => true,
                'is_top_rated' => true,
                'rating_avg_x100' => 488,
                'rating_count' => 19,
                'completed_deals_count' => 21,
                'bio' => 'متخصصة في تصميم تطبيقات SaaS ومنصات العمل العربية RTL بمنهجية تركّز على الوضوح وسرعة التحويل.',
                'skills' => ['ui-ux-design', 'brand-identity', 'tailwind-css'],
            ],
            [
                'email' => 'youssef@shagalni.local',
                'name' => 'يوسف قاسم',
                'username' => 'youssef-qasem',
                'title' => 'كاتب محتوى تسويقي ومتخصص SEO',
                'nationality' => 'الأردن',
                'hourly_rate_cents' => 2000,
                'is_verified' => true,
                'is_top_rated' => false,
                'rating_avg_x100' => 472,
                'rating_count' => 11,
                'completed_deals_count' => 13,
                'bio' => 'أساعد الشركات الناشئة على بناء محتوى عربي فصيح متصدر في محركات البحث وموجّه لزيادة المبيعات.',
                'skills' => ['arabic-copywriting', 'seo', 'translation'],
            ],
        ];

        $seededFreelancers = [];

        foreach ($freelancers as $row) {
            $skillSlugs = $row['skills'];
            unset($row['skills']);

            $user = User::query()->firstOrCreate(
                ['email' => $row['email']],
                array_merge($row, [
                    'email_verified_at' => now(),
                    'skill_verified_at' => now(),
                    'password' => Hash::make('FreelancerPass2026!'),
                    'role' => UserRole::Freelancer,
                    'is_active' => true,
                ]),
            );

            Wallet::query()->firstOrCreate(['user_id' => $user->id]);
            $user->skills()->sync($skills->only($skillSlugs)->pluck('id')->all());
            $seededFreelancers[] = $user;
        }

        $projectsData = [
            [
                'title' => 'بناء نظام حجز مواعيد طبي متكامل بـ Laravel',
                'description' => 'مطلوب مطوّر Laravel محترف لبناء منصة لحجز المواعيد الطبية تدعم العيادات المتعددة، التنبيهات عبر البريد، ولوحة تحكم للموظفين باللغة العربية RTL مع تركيز كامل على السرعة والأمان.',
                'budget_min_cents' => 40000,
                'budget_max_cents' => 90000,
                'duration_days' => 30,
                'experience_level' => ExperienceLevel::Expert,
                'status' => ProjectStatus::Open,
                'skills' => ['laravel', 'php', 'mysql', 'tailwind-css'],
            ],
            [
                'title' => 'إعادة تصميم واجهة تطبيق مالي عربي على Figma',
                'description' => 'نبحث عن مصمم UI/UX متمكن لتجديد تجربة المستخدم لتطبيق إدارة المصاريف الشخصية، مع نظام تصميم كامل (Design System) متوافق مع الوضع الداكن واللغة العربية.',
                'budget_min_cents' => 25000,
                'budget_max_cents' => 55000,
                'duration_days' => 14,
                'experience_level' => ExperienceLevel::Intermediate,
                'status' => ProjectStatus::Open,
                'skills' => ['ui-ux-design', 'brand-identity'],
            ],
            [
                'title' => 'كتابة خطة محتوى و12 مقالًا متوافقًا مع SEO',
                'description' => 'مطلوب كاتب محتوى عربي لإعداد خطة محتوى ربع سنوية لمنصة تعليمية، مع كتابة 12 مقالًا احترافيًا مدعومًا بالكلمات المفتاحية ومصاغًا بلغة عربية فصيحة وسلسة.',
                'budget_min_cents' => 12000,
                'budget_max_cents' => 28000,
                'duration_days' => 20,
                'experience_level' => ExperienceLevel::Intermediate,
                'status' => ProjectStatus::Open,
                'skills' => ['arabic-copywriting', 'seo'],
            ],
            [
                'title' => 'تدقيق أمني شامل وتقوية خادم إنتاج لينكس',
                'description' => 'نحتاج خبير أمن معلومات ومهندس DevOps لمراجعة إعدادات خادم الإنتاج (Nginx + MySQL + Redis) وإغلاق الثغرات المحتملة وإعداد النسخ الاحتياطي التلقائي.',
                'budget_min_cents' => 30000,
                'budget_max_cents' => 65000,
                'duration_days' => 10,
                'experience_level' => ExperienceLevel::Expert,
                'status' => ProjectStatus::Open,
                'skills' => ['cybersecurity', 'devops'],
            ],
            [
                'title' => 'تطوير تطبيق جوال لمتابعة الطلبات باستخدام Flutter',
                'description' => 'تطبيق بسيط وسريع لمتابعة حالة الطلبات والتنبيهات الفورية متكامل مع API قائم. نرحب بالعروض التي توضح الخطة الزمنية بدقة.',
                'budget_min_cents' => 35000,
                'budget_max_cents' => 70000,
                'duration_days' => 25,
                'experience_level' => ExperienceLevel::Beginner,
                'status' => ProjectStatus::PendingReview,
                'skills' => ['flutter'],
            ],
        ];

        $openProjects = [];

        foreach ($projectsData as $index => $pData) {
            $skillSlugs = $pData['skills'];
            unset($pData['skills']);

            $project = Project::query()->firstOrCreate(
                ['title' => $pData['title']],
                array_merge($pData, [
                    'client_id' => $client->id,
                    'slug' => 'shagalni-sample-'.($index + 1).'-'.Str::lower(Str::random(4)),
                    'published_at' => $pData['status'] === ProjectStatus::Open ? now()->subHours(($index + 1) * 6) : null,
                ]),
            );

            $project->skills()->sync($skills->only($skillSlugs)->pluck('id')->all());

            if ($project->status === ProjectStatus::Open) {
                $openProjects[] = $project;
            }
        }

        if (isset($openProjects[0]) && $seededFreelancers !== []) {
            $sampleProject = $openProjects[0];
            $amount = Money::fromCents(60000);
            $split = $amount->splitCommission(1000);

            $created = Proposal::query()->firstOrCreate(
                [
                    'project_id' => $sampleProject->id,
                    'freelancer_id' => $seededFreelancers[0]->id,
                ],
                [
                    'amount_cents' => $split['gross_cents'],
                    'commission_rate_bps' => $split['commission_rate_bps'],
                    'commission_cents' => $split['commission_cents'],
                    'net_amount_cents' => $split['net_cents'],
                    'duration_days' => 25,
                    'cover_letter' => 'مرحبًا، لدي خبرة عملية في بناء أنظمة حجز المواعيد متعددة العيادات باستخدام Laravel وMySQL مع اختبارات آلية كاملة وتوثيق نظيف. سأقوم بتقسيم التسليم إلى مراحل واضحة داخل المحادثة.',
                    'status' => ProposalStatus::Pending,
                    'editable_until' => now()->addMinutes(15),
                ],
            );

            if ($created->wasRecentlyCreated) {
                $sampleProject->increment('proposals_count');
            }
        }
    }
}
