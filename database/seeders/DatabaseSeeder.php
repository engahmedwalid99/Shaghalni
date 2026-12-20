<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // غيّر الباسورد ده قبل أي نشر حقيقي
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'مدير المنصة',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $names = ['برمجة وتطوير', 'تصميم وجرافيك', 'كتابة وترجمة', 'تسويق إلكتروني', 'فيديو وصوتيات', 'استشارات وأعمال'];
        foreach ($names as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // بيانات تجريبية للتطوير فقط
        if (app()->environment('local')) {
            $client = User::firstOrCreate(['email' => 'client@example.com'], [
                'name' => 'عميل تجريبي', 'password' => 'password', 'role' => User::ROLE_CLIENT,
            ]);
            User::firstOrCreate(['email' => 'freelancer@example.com'], [
                'name' => 'مستقل تجريبي', 'password' => 'password', 'role' => User::ROLE_FREELANCER,
                'title' => 'مطوّر ويب',
            ]);

            $demo = [
                ['برمجة وتطوير', 'بناء متجر إلكتروني بلارافيل', 'محتاج متجر كامل فيه سلة ودفع وإدارة منتجات ولوحة تحكم للطلبات.', 400, 900],
                ['تصميم وجرافيك', 'تصميم هوية بصرية لمطعم', 'شعار وألوان وقائمة طعام مطبوعة وصور للسوشيال ميديا.', 100, 250],
                ['كتابة وترجمة', 'ترجمة كتاب من الإنجليزية للعربية', 'كتاب 120 صفحة في مجال إدارة الأعمال ومحتاج مترجم متمكّن.', 150, 300],
            ];

            foreach ($demo as [$cat, $title, $desc, $min, $max]) {
                $project = $client->projects()->create([
                    'category_id' => Category::where('name', $cat)->value('id'),
                    'title' => $title, 'description' => $desc,
                    'budget_min' => $min, 'budget_max' => $max,
                ]);
                $project->forceFill(['status' => Project::APPROVED, 'approved_at' => now()])->save();
            }
        }
    }
}
