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
                'phone' => '(619) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@glintbaydetail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(619) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bays@glintbaydetail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(619) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Glintbay Auto Detail',
            'company_phone' => '(619) 555-0611',
            'company_email' => 'hello@glintbaydetail.example',
            'whatsapp' => '16195550611',
            'service_area' => 'San Diego, La Jolla, Mission Valley, Chula Vista & North County',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Express Detail Visit', 'sku' => 'DT-EXP', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Full Detail Package', 'sku' => 'DT-FULL', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 249, 'stock_qty' => 999],
            ['name' => 'Paint Correction Half-Day', 'sku' => 'DT-CORR', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Ceramic Prep + Coat', 'sku' => 'DT-CER', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 899, 'stock_qty' => 999],
            ['name' => 'Microfiber Pad Bundle', 'sku' => 'SUP-PAD', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Ceramic Kit Credit', 'sku' => 'SUP-CER', 'category' => 'supplies', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Extractor Rental (day)', 'sku' => 'EQ-EXT', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 8],
            ['name' => 'Fleet Wash — Per Unit', 'sku' => 'DT-FLT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Cruz', 'email' => 'elena@example.com', 'phone' => '(619) 555-7101', 'company' => null, 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92116', 'address' => '3200 Adams Ave'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@pacificfleet.example', 'phone' => '(619) 555-7110', 'company' => 'Pacific Fleet Rentals', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '600 W Broadway'],
            ['name' => 'Sofia Nguyen', 'email' => 'ops@lajollagarage.org', 'phone' => '(619) 555-7199', 'company' => 'La Jolla Garage Club', 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '7800 Girard Ave'],
            ['name' => 'Jonah Park', 'email' => 'jonah.park@example.com', 'phone' => '(619) 555-7188', 'company' => null, 'city' => 'Chula Vista', 'state' => 'CA', 'zip' => '91910', 'address' => '400 Third Ave'],
            ['name' => 'Ava Brooks', 'email' => 'ava@northcountycars.example', 'phone' => '(619) 555-7177', 'company' => 'North County Cars', 'city' => 'Carlsbad', 'state' => 'CA', 'zip' => '92008', 'address' => '2600 El Camino Real'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full detail — Cruz sedan', 'service_type' => 'full', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 249],
            ['customer' => 1, 'title' => 'Fleet wash day — Pacific Fleet', 'service_type' => 'fleet', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 540],
            ['customer' => 2, 'title' => 'Ceramic prep — La Jolla coupe', 'service_type' => 'ceramic', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 899],
            ['customer' => 3, 'title' => 'Interior restore — Park SUV', 'service_type' => 'interior', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 189, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Paint correction — North County Cars', 'service_type' => 'correction', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for Glintbay ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Bay intake — Elena Cruz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fleet block — Pacific Fleet'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'fleet',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Ceramic Without Honest Prep Is Just Expensive Shine',
                'excerpt' => 'Correction stages belong on the job file.',
                'cover' => 'https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1200&q=80',
                'body' => "Glintbay photographs defects and maps polish steps before any coating goes on.",
            ],
            [
                'title' => 'Fleet Wash Days That Do Not Swarm the Lobby',
                'excerpt' => 'Batch the bays, invoice per unit.',
                'cover' => 'https://images.unsplash.com/photo-1520340357439-bb0c15f49f6b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule multi-vehicle blocks with bay assignments so fleet managers get one clear report.",
            ],
            [
                'title' => 'Interior Restores Need Lot Notes',
                'excerpt' => 'What you sprayed matters next month.',
                'cover' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Extraction chemistry and leather products stay logged for repeat clients and fleet audits.",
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
            ['category' => 'issues', 'title' => 'Swirl marks after a rush wash', 'body' => "1. Photograph under shop lights.
2. Schedule a correction consult.
3. Pause aggressive compounds.
4. Quote staged polish."],
            ['category' => 'issues', 'title' => 'Ceramic water spots after day one', 'body' => "Confirm cure window notes, switch to pH-neutral wash, and document aftercare on the job."],
            ['category' => 'guides', 'title' => 'Prep your car for a full detail bay', 'body' => "1. Remove personal items.
2. Note prior coatings.
3. Share gate codes.
4. Arrive with a half tank if mobile."],
            ['category' => 'guides', 'title' => 'From intake photos to ceramic cure', 'body' => "Intake.
Wash.
Decontam.
Correct.
Coat.
Cure notes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create detail jobs.
3. Schedule bay slots.
4. Track pads and coatings.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: bay updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Pad inventory shows zero mid-correction', 'body' => "Check open jobs holding kits. Return unused pads. Reorder grit sets under threshold."],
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
