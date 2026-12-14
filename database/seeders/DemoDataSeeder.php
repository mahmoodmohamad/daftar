<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\HouseholdRequest;
use App\Models\JobApplication;
use App\Models\Note;
use App\Models\Reminder;
use App\Models\Subscription;
use App\Models\User;
use App\Models\VideoIdea;
use App\Services\BudgetService;
use App\Services\HabitStreakService;
use Illuminate\Database\Seeder;

/**
 * Sample data so a fresh clone looks like a notebook that is actually used.
 * Nothing here belongs to a real person.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->where('email', 'demo@daftar.test')->firstOrFail();

        if (Category::ownedBy($user)->exists()) {
            return;
        }

        $categories = collect([
            ['name' => 'البيت', 'color' => '#0f766e', 'sort_order' => 1],
            ['name' => 'الأكل', 'color' => '#b45309', 'sort_order' => 2],
            ['name' => 'المواصلات', 'color' => '#1d4ed8', 'sort_order' => 3],
            ['name' => 'الشغل', 'color' => '#7e22ce', 'sort_order' => 4],
            ['name' => 'الصحة', 'color' => '#b91c1c', 'sort_order' => 5],
            ['name' => 'تعليم', 'color' => '#4d7c0f', 'sort_order' => 6],
            ['name' => 'اشتراكات', 'color' => '#9d174d', 'sort_order' => 7],
        ])->mapWithKeys(function (array $row, int $index) use ($user) {
            $category = Category::create($row + [
                'user_id' => $user->id,
                'slug' => 'demo-'.$index,
            ]);

            return [$category->name => $category];
        });

        $this->expenses($user, $categories);
        $this->budget($user);
        $this->notes($user, $categories);
        $this->reminders($user, $categories);
        $this->books($user, $categories);
        $this->ideas($user, $categories);
        $this->applications($user, $categories);
        $this->habits($user);
        $this->subscriptions($user, $categories);
        $this->household($user, $categories);
    }

    private function expenses(User $user, $categories): void
    {
        $current = [
            ['فاتورة الكهربا', 320, 'البيت', 3],
            ['سوبر ماركت الأسبوع', 940, 'الأكل', 5],
            ['بنزين', 450, 'المواصلات', 6],
            ['دومين ودفع استضافة', 610, 'الشغل', 8],
            ['صيدلية', 175, 'الصحة', 9],
            ['كورس Laravel', 1200, 'تعليم', 11],
            ['عشاء بره', 260, 'الأكل', 12],
            ['نت البيت', 380, 'البيت', 14],
            ['ميكروباص ومترو', 120, 'المواصلات', 15],
            ['كتب PDF مطبوعة', 340, 'تعليم', 17],
        ];

        $previous = [
            ['فاتورة الميه', 140, 'البيت'],
            ['سوبر ماركت', 1120, 'الأكل'],
            ['بنزين', 500, 'المواصلات'],
            ['دواء', 90, 'الصحة'],
            ['اشتراك Flow', 550, 'اشتراكات'],
            ['قهوة الشغل', 180, 'الشغل'],
        ];

        $month = now()->startOfMonth();

        foreach ($current as [$title, $amount, $category, $day]) {
            Expense::create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'amount' => $amount,
                'spent_at' => $month->copy()->addDays($day - 1)->min(now())->toDateString(),
            ]);
        }

        foreach ($previous as [$title, $amount, $category]) {
            Expense::create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'amount' => $amount,
                'spent_at' => $month->copy()->subMonth()->addDays(12)->toDateString(),
            ]);
        }
    }

    private function budget(User $user): void
    {
        $service = app(BudgetService::class);
        $service->setBudget($user, now(), 9000, 'سقف الشهر الأساسي');
        $service->setBudget($user, now()->subMonth(), 8000);
    }

    private function notes(User $user, $categories): void
    {
        $notes = [
            ['أفكار لتحسين سكربت الفيديو', "١. ابدأ بسؤال مباشر\n٢. وضّح المشكلة في ١٥ ثانية\n٣. الحل خطوة بخطوة\n٤. اقفل بسؤال للتعليقات", 'الشغل', true],
            ['كلمات مرور جديدة', 'أغيّر كلمة مرور الراوتر قبل نهاية الشهر.', 'البيت', false],
            ['مصاريف لازم أراجعها', 'الاشتراكات الشهرية بقت أكتر من اللازم. راجع Flow وFigma.', 'اشتراكات', true],
            ['أسئلة مقابلة Laravel', 'Service Container، Middleware، Queues، Testing، N+1.', 'تعليم', false],
            ['قائمة مشتريات العيد', 'هدوم، حلويات، هدايا للأطفال.', 'البيت', false],
            ['ملاحظات قراءة', 'التركيز على الأنظمة اللي بتوفر وقت أكتر من الأدوات الجديدة.', 'تعليم', false],
        ];

        foreach ($notes as [$title, $body, $category, $pinned]) {
            Note::create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'body' => $body,
                'is_pinned' => $pinned,
            ]);
        }
    }

    private function reminders(User $user, $categories): void
    {
        $items = [
            ['ادفع فاتورة الكهربا', 2, 'high', 'البيت'],
            ['راجع عقد الشغل', 4, 'normal', 'الشغل'],
            ['مكالمة مع العميل', 7, 'high', 'الشغل'],
            ['تجديد رخصة العربية', 20, 'low', 'المواصلات'],
        ];

        foreach ($items as [$title, $days, $priority, $category]) {
            Reminder::create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'remind_at' => now()->addDays($days)->setTime(10, 0),
                'priority' => $priority,
            ]);
        }

        Reminder::create([
            'user_id' => $user->id,
            'category_id' => $categories['الصحة']->id,
            'title' => 'حجز تحاليل',
            'remind_at' => now()->subDays(2)->setTime(9, 0),
            'priority' => 'high',
        ]);

        Reminder::create([
            'user_id' => $user->id,
            'title' => 'سدد اشتراك النت',
            'remind_at' => now()->subDays(6)->setTime(12, 0),
            'priority' => 'normal',
            'is_done' => true,
            'completed_at' => now()->subDays(6),
        ]);
    }

    private function books(User $user, $categories): void
    {
        Book::create([
            'user_id' => $user->id,
            'category_id' => $categories['تعليم']->id,
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'status' => 'reading',
            'total_pages' => 464,
            'current_page' => 210,
            'started_at' => now()->subDays(25)->toDateString(),
        ]);

        Book::create([
            'user_id' => $user->id,
            'category_id' => $categories['تعليم']->id,
            'title' => 'Refactoring',
            'author' => 'Martin Fowler',
            'status' => 'want',
            'total_pages' => 448,
        ]);

        Book::create([
            'user_id' => $user->id,
            'category_id' => $categories['تعليم']->id,
            'title' => 'The Pragmatic Programmer',
            'author' => 'Hunt & Thomas',
            'status' => 'finished',
            'total_pages' => 352,
            'current_page' => 352,
            'rating' => 5,
            'started_at' => now()->subDays(90)->toDateString(),
            'finished_at' => now()->subDays(40)->toDateString(),
        ]);

        Book::create([
            'user_id' => $user->id,
            'title' => 'العادات الذرية',
            'author' => 'James Clear',
            'status' => 'reading',
            'total_pages' => 320,
            'current_page' => 96,
            'started_at' => now()->subDays(10)->toDateString(),
        ]);
    }

    private function ideas(User $user, $categories): void
    {
        $ideas = [
            ['ألف ومضة', 'إزاي تتعلم Laravel في ٣٠ يوم', 'الطريقة اللي بدأت بيها من الصفر', 'published', 'https://www.youtube.com/'],
            ['ألف ومضة', 'أخطاء بتحصل في كل مشروع Laravel', '٩٠% من المطورين بيعملوها', 'filming', null],
            ['ألف ومضة', 'ليه n8n مش بديل عن الكود', 'الفرق الحقيقي بين الأتمتة والبرمجة', 'script', null],
            ['خطوة وذكرى', 'حاجات صغيرة بتغيّر يومك', 'ابدأ بحاجة واحدة بس', 'idea', null],
            ['خطوة وذكرى', 'القراءة قبل النوم بدل السوشيال', 'تجربة ٣٠ يوم', 'idea', null],
            ['خطوة وذكرى', 'مذاكرة في ٢٥ دقيقة', 'طريقة بومودورو ببساطة', 'published', 'https://www.youtube.com/'],
        ];

        foreach ($ideas as [$channel, $title, $hook, $status, $url]) {
            VideoIdea::create([
                'user_id' => $user->id,
                'category_id' => $categories['الشغل']->id,
                'channel' => $channel,
                'title' => $title,
                'hook' => $hook,
                'status' => $status,
                'published_url' => $url,
            ]);
        }
    }

    private function applications(User $user, $categories): void
    {
        $items = [
            ['شركة نيل سوفت', 'Senior Laravel Developer', 'applied', 3, 'لينكدإن'],
            ['مؤسسة كتاب', 'Backend Engineer', 'interview', 9, 'وظفني'],
            ['أكاديمية إتقان', 'Full Stack Developer', 'screening', 6, 'لينكدإن'],
            ['Startup Hub', 'PHP Developer', 'rejected', 14, 'مباشر'],
            ['بيت التصميم', 'Laravel Developer', 'offer', 18, 'Mostaql'],
            ['مجموعة الدلتا', 'Software Engineer', 'applied', 1, 'لينكدإن'],
        ];

        foreach ($items as [$company, $role, $status, $days, $source]) {
            JobApplication::create([
                'user_id' => $user->id,
                'category_id' => $categories['الشغل']->id,
                'company' => $company,
                'role' => $role,
                'status' => $status,
                'source' => $source,
                'applied_at' => now()->subDays($days)->toDateString(),
                'follow_up_at' => in_array($status, ['applied', 'screening'], true) ? now()->addDays(2)->toDateString() : null,
                'salary_note' => '25k–35k',
            ]);
        }
    }

    private function habits(User $user): void
    {
        $service = app(HabitStreakService::class);

        $habits = [
            ['قراءة ٢٠ صفحة', '#0f766e', 7],
            ['رياضة ٢٠ دقيقة', '#b45309', 4],
            ['مراجعة كود', '#1d4ed8', 5],
            ['نوم قبل ١٢', '#7e22ce', 7],
        ];

        foreach ($habits as [$name, $color, $target]) {
            $habit = Habit::create([
                'user_id' => $user->id,
                'name' => $name,
                'color' => $color,
                'target_per_week' => $target,
            ]);

            for ($days = 0; $days < 21; $days++) {
                $date = now()->subDays($days);

                if ($days % 3 !== 0 || $days < 4) {
                    $service->toggle($habit, $date);
                }
            }
        }
    }

    private function subscriptions(User $user, $categories): void
    {
        $items = [
            ['Google Flow', 550, 'monthly', 6],
            ['GitHub Pro', 4, 'monthly', 12],
            ['Vercel Pro', 20, 'monthly', 19],
            ['Figma', 15, 'monthly', 25],
            ['استضافة الموقع', 2400, 'yearly', 60],
        ];

        foreach ($items as [$name, $amount, $cycle, $days]) {
            Subscription::create([
                'user_id' => $user->id,
                'category_id' => $categories['اشتراكات']->id,
                'name' => $name,
                'amount' => $amount,
                'currency' => in_array($name, ['GitHub Pro', 'Vercel Pro', 'Figma'], true) ? 'USD' : 'EGP',
                'cycle' => $cycle,
                'next_renewal_at' => now()->addDays($days)->toDateString(),
                'remind_days_before' => 3,
            ]);
        }
    }

    private function household(User $user, $categories): void
    {
        $items = [
            ['سلك كهربا ٣ متر', 120, 'needed', 'أمينة'],
            ['لمبات ليد ٥ قطع', 350, 'ordered', 'محمود'],
            ['مصفاة مطبخ', 180, 'bought', 'أمينة'],
            ['شنطة مسامير ومفكات', 260, 'needed', null],
            ['مروحة غرفة الأطفال', 1450, 'needed', 'محمود'],
        ];

        foreach ($items as [$title, $amount, $status, $assignee]) {
            HouseholdRequest::create([
                'user_id' => $user->id,
                'category_id' => $categories['البيت']->id,
                'title' => $title,
                'estimated_amount' => $amount,
                'status' => $status,
                'assignee' => $assignee,
                'needed_by' => now()->addDays(7)->toDateString(),
                'completed_at' => $status === 'done' ? now() : null,
            ]);
        }
    }
}
