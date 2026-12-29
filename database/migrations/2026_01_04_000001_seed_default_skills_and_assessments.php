<?php

use App\Models\Skill;
use Database\Seeders\AssessmentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('skills') && Skill::query()->count() === 0) {
            $skills = [
                ['name' => 'Laravel', 'slug' => 'laravel', 'group' => 'برمجة وتطوير'],
                ['name' => 'PHP', 'slug' => 'php', 'group' => 'برمجة وتطوير'],
                ['name' => 'MySQL', 'slug' => 'mysql', 'group' => 'برمجة وتطوير'],
                ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css', 'group' => 'برمجة وتطوير'],
                ['name' => 'JavaScript', 'slug' => 'javascript', 'group' => 'برمجة وتطوير'],
                ['name' => 'React', 'slug' => 'react', 'group' => 'برمجة وتطوير'],
                ['name' => 'Vue.js', 'slug' => 'vuejs', 'group' => 'برمجة وتطوير'],
                ['name' => 'Node.js', 'slug' => 'nodejs', 'group' => 'برمجة وتطوير'],
                ['name' => 'Python', 'slug' => 'python', 'group' => 'برمجة وتطوير'],
                ['name' => 'WordPress', 'slug' => 'wordpress', 'group' => 'برمجة وتطوير'],
                ['name' => 'Shopify', 'slug' => 'shopify', 'group' => 'تجارة إلكترونية'],
                ['name' => 'Flutter', 'slug' => 'flutter', 'group' => 'تطبيقات الجوال'],
                ['name' => 'React Native', 'slug' => 'react-native', 'group' => 'تطبيقات الجوال'],
                ['name' => 'تصميم UI/UX', 'slug' => 'ui-ux-design', 'group' => 'تصميم'],
                ['name' => 'تصميم الهوية البصرية', 'slug' => 'brand-identity', 'group' => 'تصميم'],
                ['name' => 'التصميم الجرافيكي', 'slug' => 'graphic-design', 'group' => 'تصميم'],
                ['name' => 'مونتاج الفيديو', 'slug' => 'video-editing', 'group' => 'تصميم'],
                ['name' => 'كتابة المحتوى العربي', 'slug' => 'arabic-copywriting', 'group' => 'محتوى وترجمة'],
                ['name' => 'الترجمة الاحترافية', 'slug' => 'translation', 'group' => 'محتوى وترجمة'],
                ['name' => 'تحسين محركات البحث SEO', 'slug' => 'seo', 'group' => 'تسويق'],
                ['name' => 'إدارة الحملات الإعلانية', 'slug' => 'paid-ads', 'group' => 'تسويق'],
                ['name' => 'أمن المعلومات', 'slug' => 'cybersecurity', 'group' => 'برمجة وتطوير'],
                ['name' => 'إدارة الخوادم DevOps', 'slug' => 'devops', 'group' => 'برمجة وتطوير'],
                ['name' => 'تحليل البيانات', 'slug' => 'data-analysis', 'group' => 'بيانات'],
            ];

            foreach ($skills as $row) {
                Skill::query()->firstOrCreate(['slug' => $row['slug']], array_merge($row, ['is_active' => true]));
            }
        }

        if (Schema::hasTable('assessment_specialties') && Schema::hasTable('assessment_questions')) {
            (new AssessmentSeeder)->run();
        }
    }

    public function down(): void {}
};
