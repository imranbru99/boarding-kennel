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
                'phone' => '(303) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgebarkkennels.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@ridgebarkkennels.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgebark Kennels',
            'company_phone' => '(303) 555-0156',
            'company_email' => 'hello@ridgebarkkennels.example',
            'whatsapp' => '13035550156',
            'service_area' => 'Denver, Aurora, Lakewood, Highlands & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Overnight Boarding Night', 'sku' => 'BRD-NIGHT', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Daycare Day', 'sku' => 'BRD-DAY', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Luxury Suite Night', 'sku' => 'BRD-SUITE', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Medication Admin / day', 'sku' => 'BRD-MED', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Late Pickup Window', 'sku' => 'BRD-LATE', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Temperament Eval', 'sku' => 'BRD-EVAL', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Bedding Laundry Pack', 'sku' => 'SUP-BED', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Treat Enrichment Pack', 'sku' => 'SUP-TRT', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Olivia Reed', 'email' => 'olivia@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80220', 'address' => '1400 Monaco Pkwy'],
            ['name' => 'Jake Morales', 'email' => 'jake@highlandsdogs.com', 'phone' => '(303) 555-3310', 'company' => 'Highlands Dogs', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '3200 Tejon St'],
            ['name' => 'Nina Patel', 'email' => 'ops@aurorapaws.org', 'phone' => '(303) 555-3399', 'company' => 'Aurora Paws Club', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '980 Havana St'],
            ['name' => 'Chris Boone', 'email' => 'chris.boone@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '200 Wadsworth Blvd'],
            ['name' => 'Emma Zhao', 'email' => 'emma@frontangevet.com', 'phone' => '(303) 555-3177', 'company' => 'Front Range Vet Partners', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '1800 N Downing St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Boarding — Olivia 4 nights', 'service_type' => 'overnight', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 192],
            ['customer' => 1, 'title' => 'Suite stay — Highlands senior', 'service_type' => 'suite', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 375],
            ['customer' => 2, 'title' => 'Daycare week — Aurora Paws', 'service_type' => 'daycare', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => 'Eval + board — Boone', 'service_type' => 'eval', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 144, 'final_amount' => 144],
            ['customer' => 4, 'title' => 'Meds boarding — clinic foster', 'service_type' => 'meds', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 360, 'final_amount' => 350],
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
                    'notes' => 'Seeded demo job for Ridgebark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Check-in — Olivia Reed'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'checkin',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Eval — Chris Boone'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Temperament Evals Happen Before Peak Weeks',
                'excerpt' => 'Holiday capacity is not the time to discover play issues.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgebark requires meet & greets so groups stay safe when the kennel is full.",
            ],
            [
                'title' => 'Medication Logs Owners Can Trust',
                'excerpt' => 'Dose time and food notes belong on the stay chart.',
                'cover' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "We refuse vague verbal-only meds instructions for multi-day boarding.",
            ],
            [
                'title' => 'Suite vs Standard Run — Who Needs Quiet',
                'excerpt' => 'Seniors and anxious dogs often board better with less yard volume.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Suite upgrades are about recovery space, not just aesthetics.",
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
            ['category' => 'issues', 'title' => 'Dog not eating during first boarding night', 'body' => "1. Check home food notes.
2. Offer familiar meal timing.
3. Log intake.
4. Call owner if refusal continues past morning."],
            ['category' => 'issues', 'title' => 'Vaccine record expired at check-in', 'body' => "Do not board until records are current; offer to hold a future reservation once docs update."],
            ['category' => 'guides', 'title' => 'Prep for a boarding stay', 'body' => "1. Update vaccines.
2. Pack labeled food.
3. Write meds schedule.
4. Arrive at booked check-in window."],
            ['category' => 'guides', 'title' => 'From eval to confirmed reservation', 'body' => "Eval.
Vaccine check.
Quote nights.
Deposit.
Stay chart.
Check-in."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients/dogs.
2. Create a stay job.
3. Schedule check-ins.
4. Track bedding and treats.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: floor notes and check-in updates."],
            ['category' => 'troubleshoot', 'title' => 'Suite shows available but dog already assigned', 'body' => "Recount occupancy on the stay board, fix the double assignment, and notify both owners if times conflict."],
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
