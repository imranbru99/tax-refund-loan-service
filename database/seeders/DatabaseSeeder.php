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
                'phone' => '(404) 555-0214',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@refundlanecapital.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0214',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@refundlanecapital.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0214',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Refundlane Capital',
            'company_phone' => '(404) 555-0214',
            'company_email' => 'hello@refundlanecapital.example',
            'whatsapp' => '14045550214',
            'service_area' => 'Atlanta, Decatur, Marietta, Sandy Springs & metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Advance Consult Seat', 'sku' => 'TRL-CONS', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 49, 'stock_qty' => 999],
            ['name' => 'RAL Processing Desk', 'sku' => 'TRL-RAL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'RAC Checkout Desk', 'sku' => 'TRL-RAC', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'IRS Status Monitor Week', 'sku' => 'TRL-STAT', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Document Readiness Kit', 'sku' => 'TRL-DOCS', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 120],
            ['name' => 'Tax-Season Appointment Block', 'sku' => 'TRL-SEAS', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'ID Scan Sleeve Pack', 'sku' => 'SUP-ID', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Bank Letter Template Pack', 'sku' => 'SUP-BANK', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Miles', 'email' => 'jordan@example.com', 'phone' => '(404) 555-3401', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '675 Ponce de Leon Ave'],
            ['name' => 'Aisha Benton', 'email' => 'aisha@peachhr.example', 'phone' => '(404) 555-3410', 'company' => 'Peach HR Coop', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '150 E Ponce de Leon'],
            ['name' => 'Luis Ortega', 'email' => 'ops@mariettaworks.org', 'phone' => '(770) 555-3499', 'company' => 'Marietta Works', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '240 Lemon St'],
            ['name' => 'Priya Shah', 'email' => 'priya.shah@example.com', 'phone' => '(678) 555-3188', 'company' => null, 'city' => 'Sandy Springs', 'state' => 'GA', 'zip' => '30328', 'address' => '6000 Lake Forrest Dr'],
            ['name' => 'Devon Blake', 'email' => 'devon@atlantafleet.example', 'phone' => '(404) 555-3177', 'company' => 'Atlanta Fleet Care', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30318', 'address' => '1000 Marietta St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'RAL advance — Jordan Miles', 'service_type' => 'ral', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 125],
            ['customer' => 1, 'title' => 'Document readiness — Peach HR Coop', 'service_type' => 'docs', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 300],
            ['customer' => 2, 'title' => 'Status monitor — Marietta Works', 'service_type' => 'status', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 225],
            ['customer' => 3, 'title' => 'Advance consult — Priya Shah', 'service_type' => 'consult', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 49, 'final_amount' => 49],
            ['customer' => 4, 'title' => 'RAC checkout — Atlanta Fleet Care', 'service_type' => 'rac', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 285, 'final_amount' => 285],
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
                    'notes' => 'Seeded demo job for Refundlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Consult — Jordan Miles'],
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
            ['title' => 'Doc kit review — Peach HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'docs',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Fee Clarity Before Refund Season Peaks',
                'excerpt' => 'Net funding should not be a surprise.',
                'cover' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Refundlane quotes fees on the consult so Atlanta clients see what lands in the account.",
            ],
            [
                'title' => 'Why Status Codes Belong on the File',
                'excerpt' => 'Generic IRS pages leave people guessing.',
                'cover' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach acknowledgement notes to the advance job so advisors answer from one screen.",
            ],
            [
                'title' => 'Document Kits That Cut Rework',
                'excerpt' => 'Missing W-2s stall funding overnight.',
                'cover' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Readiness checklists live with the application before tax-season volume spikes.",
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
            ['category' => 'issues', 'title' => 'Advance delayed after acknowledgement', 'body' => "1. Confirm bank letter on file.
2. Re-check IRS status code.
3. Log expected funding window.
4. Message client with next checkpoint."],
            ['category' => 'issues', 'title' => 'Missing W-2 blocking consult', 'body' => "Send document kit, hold RAL desk, and reschedule when IDs and wage forms are complete."],
            ['category' => 'guides', 'title' => 'Prep for a refund advance consult', 'body' => "1. Bring photo ID.
2. Gather W-2s or 1099s.
3. Confirm bank routing.
4. Review fee estimate before signing."],
            ['category' => 'guides', 'title' => 'From consult to funding', 'body' => "Consult.
Docs.
Application.
Acknowledgement.
Status monitor.
Funding note.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create advance files.
3. Schedule consults.
4. Track document kits.
5. Invoice desks.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: advances, inventory, invoices, scheduling.
Staff: appointment and status updates."],
            ['category' => 'troubleshoot', 'title' => 'Document kit stock low mid-season', 'body' => "Check open files holding sleeves. Return unused packs. Reorder ID scan sleeves if under threshold."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
