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
                'phone' => '(541) 555-0713',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@craglineoutfitters.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-0713',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@craglineoutfitters.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-0713',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cragline Outfitters',
            'company_phone' => '(541) 555-0713',
            'company_email' => 'hello@craglineoutfitters.example',
            'whatsapp' => '15415550713',
            'service_area' => 'Bend, Sisters, Redmond, Sunriver & Central Oregon',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Climb Kit Day', 'sku' => 'AD-CLIM', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Paddle Kit Day', 'sku' => 'AD-PAD', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Trail Package Overnight', 'sku' => 'AD-TRL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Intro Clinic Seat', 'sku' => 'AD-CLIN', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Guided Half-Day Seat', 'sku' => 'AD-GUID', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 189, 'stock_qty' => 999],
            ['name' => 'Chalk Bag Retail', 'sku' => 'SUP-CHK', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 50],
            ['name' => 'PFD Rental Day', 'sku' => 'EQ-PFD', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 18, 'stock_qty' => 40],
            ['name' => 'Helmet Rental Day', 'sku' => 'EQ-HLM', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 15, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Noah Pierce', 'email' => 'noah@example.com', 'phone' => '(541) 555-8301', 'company' => null, 'city' => 'Bend', 'state' => 'OR', 'zip' => '97703', 'address' => '1000 NW Bond'],
            ['name' => 'Ava Mendel', 'email' => 'ava@sistersclimb.example', 'phone' => '(541) 555-8310', 'company' => 'Sisters Climb Club', 'city' => 'Sisters', 'state' => 'OR', 'zip' => '97759', 'address' => '200 E Cascade'],
            ['name' => 'Chris Ortiz', 'email' => 'ops@sunriverpaddle.org', 'phone' => '(541) 555-8399', 'company' => 'Sunriver Paddle Co', 'city' => 'Sunriver', 'state' => 'OR', 'zip' => '97707', 'address' => '57033 Abbot Dr'],
            ['name' => 'Riley Fox', 'email' => 'riley.fox@example.com', 'phone' => '(541) 555-8388', 'company' => null, 'city' => 'Redmond', 'state' => 'OR', 'zip' => '97756', 'address' => '400 SW Evergreen'],
            ['name' => 'Jade Kim', 'email' => 'jade@deschutesguides.example', 'phone' => '(541) 555-8377', 'company' => 'Deschutes Guides', 'city' => 'Bend', 'state' => 'OR', 'zip' => '97702', 'address' => '61535 S Hwy 97'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Climb kit — Pierce weekend', 'service_type' => 'climb', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 110],
            ['customer' => 1, 'title' => 'Clinic — Sisters Climb Club', 'service_type' => 'clinic', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 712],
            ['customer' => 2, 'title' => 'Paddle kit — Sunriver Paddle Co', 'service_type' => 'paddle', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 450],
            ['customer' => 3, 'title' => 'Trail overnight — Fox', 'service_type' => 'trail', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 190, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Guided half-day — Deschutes Guides', 'service_type' => 'guided', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 756, 'final_amount' => 756],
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
                    'notes' => 'Seeded demo job for Cragline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2) : 0,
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
            ['title' => 'Fit session — Noah Pierce'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fit',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Clinic start — Sisters Climb Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Inspection Notes Belong on the Kit ID',
                'excerpt' => 'Condition is not a vibe.',
                'cover' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cragline logs harness and helmet checks so Bend climbers know what left the counter.",
            ],
            [
                'title' => 'Clinics Need Real Instructor Hours',
                'excerpt' => 'Class size is a safety control.',
                'cover' => 'https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book intro sessions against instructor calendars — not hopeful walk-ins.",
            ],
            [
                'title' => 'Paddle Kits Include Route Class Notes',
                'excerpt' => 'PFDs alone are not a plan.',
                'cover' => 'https://images.unsplash.com/photo-1493246507267-6c2c395dc518?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every paddle rental stores river guidance and return windows on the job.",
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
            ['category' => 'issues', 'title' => 'Harness return with fray', 'body' => "1. Quarantine kit.
2. Photo damage.
3. Charge deposit per policy.
4. Order replacement SKU."],
            ['category' => 'issues', 'title' => 'Clinic overbooked', 'body' => "Cap seats to gear sets, move overflow to next slot, and note waitlist on the appointment."],
            ['category' => 'guides', 'title' => 'Prep for a climb kit pickup', 'body' => "1. Know shoe size.
2. Bring ID and deposit card.
3. Confirm crag plan.
4. Arrive 20 minutes early for fit."],
            ['category' => 'guides', 'title' => 'From reserve to return', 'body' => "Reserve.
Fit.
Inspect.
Depart.
Return check.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental jobs.
3. Schedule clinics.
4. Track PFDs and helmets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: kit status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit count shows out but shelf is full', 'body' => "Scan return logs, clear stale open jobs, and recount climb kits."],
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
