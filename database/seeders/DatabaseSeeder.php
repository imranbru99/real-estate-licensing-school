<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(480) 555-0186',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@deedwellre.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0186',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@deedwellre.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0186',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Deedwell Real Estate School',
            'company_phone' => '(480) 555-0186',
            'company_email' => 'hello@deedwellre.example',
            'whatsapp' => '14805550186',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa, Chandler & the East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Salesperson Pre-License Package', 'sku' => 'RE-PRE', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 599, 'stock_qty' => 999],
            ['name' => 'Broker Coursework Package', 'sku' => 'RE-BRK', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 749, 'stock_qty' => 999],
            ['name' => 'Exam Drill Lab Seat', 'sku' => 'RE-LAB', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 79, 'stock_qty' => 999],
            ['name' => 'Evening Cohort Month', 'sku' => 'RE-EVE', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 249, 'stock_qty' => 999],
            ['name' => 'Post-License Package', 'sku' => 'RE-POST', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 349, 'stock_qty' => 999],
            ['name' => 'Arizona Law Outline Binder', 'sku' => 'SUP-LAW', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Practice Exam Credit Pack', 'sku' => 'SUP-EXAM', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Broker Intro Night Seat', 'sku' => 'RE-NIGHT', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lauren Kim', 'email' => 'lauren.kim@example.com', 'phone' => '(480) 555-3301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2400 E Camelback'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@scottsdalebrokerage.example', 'phone' => '(480) 555-3310', 'company' => 'Scottsdale Brokerage Collective', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '4200 N Scottsdale Rd'],
            ['name' => 'Sofia Alvarez', 'email' => 'ops@tempehousingcoop.example', 'phone' => '(480) 555-3399', 'company' => 'Tempe Housing Co-op', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '100 E 5th St'],
            ['name' => 'Noah Grant', 'email' => 'noah.grant@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 N Center'],
            ['name' => 'Avery Chen', 'email' => 'avery@chandlerhomes.example', 'phone' => '(480) 555-3177', 'company' => 'Chandler Homes Group', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85225', 'address' => '300 S Arizona Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pre-license — Lauren Kim', 'service_type' => 'prelicense', 'status' => 'scheduled', 'sq_ft' => 90, 'quoted_amount' => 599],
            ['customer' => 1, 'title' => 'Evening cohort — Scottsdale Brokerage', 'service_type' => 'evening', 'status' => 'in_progress', 'sq_ft' => 36, 'quoted_amount' => 2490],
            ['customer' => 2, 'title' => 'Exam labs — Tempe Housing Co-op', 'service_type' => 'exam_lab', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 948],
            ['customer' => 3, 'title' => 'Post-license — Grant', 'service_type' => 'postlicense', 'status' => 'completed', 'sq_ft' => 30, 'quoted_amount' => 349, 'final_amount' => 349],
            ['customer' => 4, 'title' => 'Broker night — Chandler Homes', 'service_type' => 'broker_night', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 225],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Deedwell ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Enrollment consult — Lauren Kim'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Evening cohort — Scottsdale group'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Pre-Licensing Hours Without the Scramble',
                'excerpt' => 'Attendance belongs on the student job.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deedwell keeps Valley candidates audit-ready with module checkpoints and hour logs.",
            ],
            [
                'title' => 'Exam Drills Should Change Tomorrow\'s Study',
                'excerpt' => 'Practice scores are wasted if ignored.',
                'cover' => 'https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our labs push weak domains into the next evening block.",
            ],
            [
                'title' => 'Post-License Before the First Listing Rush',
                'excerpt' => 'First-year hours are easier before volume hits.',
                'cover' => 'https://images.unsplash.com/photo-1560520031-3a4dc4e9de0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule packages so new agents are not racing the calendar.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Missed evening cohort module', 'body' => "1. Message staff.
2. Mark attendance gap.
3. Assign make-up content.
4. Re-book quiz checkpoint."],
            ['category' => 'issues', 'title' => 'Practice exam score stuck in contracts domain', 'body' => "Add a focused drill lab; update study plan; retest within a week."],
            ['category' => 'guides', 'title' => 'First week after enrollment', 'body' => "1. Confirm hour requirements.
2. Pick up binder.
3. Schedule first exam lab.
4. Set target test month."],
            ['category' => 'guides', 'title' => 'From pre-license to broker intro night', 'body' => "Hours.
Exam drills.
State exam.
Post-license plan.
Broker intro.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students.
2. Create cohort jobs.
3. Schedule classes/labs.
4. Track binders/exam credits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: students, inventory, invoices, scheduling.
Staff: classroom appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Exam credit pack shows zero', 'body' => "Recount credits. Check open lab seats. Adjust stock and re-link SKUs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
