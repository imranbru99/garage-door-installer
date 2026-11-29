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
                'phone' => '(214) 555-0262',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@trackwell.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0262',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@trackwell.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Trackwell Garage Doors',
            'company_phone' => '(214) 555-0262',
            'company_email' => 'hello@trackwell.example',
            'whatsapp' => '12145550262',
            'service_area' => 'Dallas, Plano, Irving & Collin County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Insulated Sectional Door (16x7)', 'sku' => 'DR-SEC-16', 'category' => 'equipment', 'unit_cost' => 980, 'unit_price' => 1890, 'stock_qty' => 12],
            ['name' => 'Carriage Panel Door (9x7)', 'sku' => 'DR-CAR-9', 'category' => 'equipment', 'unit_cost' => 720, 'unit_price' => 1450, 'stock_qty' => 10],
            ['name' => 'Belt Drive Opener Kit', 'sku' => 'OP-BELT-1', 'category' => 'equipment', 'unit_cost' => 210, 'unit_price' => 420, 'stock_qty' => 28],
            ['name' => 'Torsion Spring Pair', 'sku' => 'SP-TOR-1', 'category' => 'supplies', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Bottom Weather Seal', 'sku' => 'SEAL-BT-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Nylon Roller Pack', 'sku' => 'ROLL-NY-1', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Tune-Up Visit', 'sku' => 'SVC-TUNE-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Commercial Sectional (quote)', 'sku' => 'DR-COM-Q', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Tina Morales', 'email' => 'tina@example.com', 'phone' => '(214) 555-3301', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75206', 'address' => '5600 Greenville Ave'],
            ['name' => 'Brad Nguyen', 'email' => 'brad@planobuilds.example', 'phone' => '(972) 555-3310', 'company' => 'Plano Builds', 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '6000 Legacy Dr'],
            ['name' => 'Aisha Cole', 'email' => 'ops@irvingyards.example', 'phone' => '(972) 555-3399', 'company' => 'Irving Yards', 'city' => 'Irving', 'state' => 'TX', 'zip' => '75062', 'address' => '200 E Irving Blvd'],
            ['name' => 'Chris Park', 'email' => 'chris.park@example.com', 'phone' => '(214) 555-3188', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75219', 'address' => '3500 Oak Lawn'],
            ['name' => 'Sofia Berg', 'email' => 'sofia@oakpine.example', 'phone' => '(469) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Richardson', 'state' => 'TX', 'zip' => '75080', 'address' => '100 N Central'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'New insulated door — Morales', 'service_type' => 'install', 'status' => 'scheduled', 'sq_ft' => 16, 'quoted_amount' => 2100],
            ['customer' => 1, 'title' => 'Opener upgrade — Plano Builds', 'service_type' => 'opener', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'Spring service — Irving Yards', 'service_type' => 'spring', 'status' => 'quoted', 'sq_ft' => 14, 'quoted_amount' => 280],
            ['customer' => 3, 'title' => 'Tune-up — Oak Lawn', 'service_type' => 'tune', 'status' => 'completed', 'sq_ft' => 9, 'quoted_amount' => 129, 'final_amount' => 129],
            ['customer' => 4, 'title' => 'Commercial door — Richardson shop', 'service_type' => 'commercial', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 4800, 'final_amount' => 4750],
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
                    'notes' => 'Seeded demo job for Trackwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Measure — Morales door'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install — Plano Builds opener'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Measure a Garage Opening the Right Way',
                'excerpt' => 'Headroom and sideroom decide the door — not a brochure.',
                'cover' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trackwell verifies jambs before ordering so installs do not stall on site.",
            ],
            [
                'title' => 'Broken Spring Safety: What Not to DIY',
                'excerpt' => 'Torsion springs store dangerous energy.',
                'cover' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Call a tech. We document wind counts and rebalance after replacement.",
            ],
            [
                'title' => 'Quiet Openers for Dallas Townhomes',
                'excerpt' => 'Belt drives and soft-close settings matter in shared walls.',
                'cover' => 'https://images.unsplash.com/photo-1600573472591-ee6981cf35b6?auto=format&fit=crop&w=1200&q=80',
                'body' => "We set force and photo-eyes so neighbors hear less motor noise.",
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
            ['category' => 'issues', 'title' => 'Door opens unevenly', 'body' => "Stop using the door. Check for cable issues. Schedule a balance and spring inspection."],
            ['category' => 'issues', 'title' => 'Opener reverses without obstruction', 'body' => "Clean photo-eyes, check alignment, then adjust force settings with a tech."],
            ['category' => 'guides', 'title' => 'Prep checklist before install day', 'body' => "Clear the driveway. Unlock gate. Note Wi-Fi for smart openers. Move vehicles."],
            ['category' => 'guides', 'title' => 'From measure to warranty', 'body' => "Measure.
Order panels.
Install day.
Opener setup.
Warranty packet."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a door job.
3. Schedule measure/install.
4. Track door and opener inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field tickets and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Door kit shows sold but still in warehouse', 'body' => "Update job status and stock after physical count."],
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
