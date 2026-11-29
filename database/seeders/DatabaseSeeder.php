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
                'phone' => '(312) 555-0983',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@prismroutetravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0983',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@prismroutetravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0983',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Prismroute Travel Collective',
            'company_phone' => '(312) 555-0983',
            'company_email' => 'hello@prismroutetravel.example',
            'whatsapp' => '13125550983',
            'service_area' => 'Chicago, Evanston, Oak Park & remote LGBTQ+ clients nationwide',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'LGBTQ+ Travel Brief', 'sku' => 'PR-BRIEF', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Welcoming Destination Dossier', 'sku' => 'PR-DOS', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Couple & Group Itinerary', 'sku' => 'PR-ITIN', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Pride Event Booking Desk', 'sku' => 'PR-PRIDE', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Honeymoon & Celebration Trip', 'sku' => 'PR-CEL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Concierge Credit Pack', 'sku' => 'PR-CON', 'category' => 'supplies', 'unit_cost' => 150, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'PR-INS', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 115, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'PR-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 100, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '222 W Merchandise Mart Plaza'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@evanstonpride.example', 'phone' => '(847) 555-3310', 'company' => 'Evanston Pride Travel Circle', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1603 Orrington Ave'],
            ['name' => 'Priya Singh', 'email' => 'ops@oakparkinclusive.example', 'phone' => '(708) 555-3399', 'company' => 'Oak Park Inclusive Trips', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '123 Madison St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '875 N Michigan Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@chicagolgbqt.example', 'phone' => '(312) 555-3177', 'company' => 'Chicago LGBTQ Travel Net', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '1000 W Fulton Market'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 175],
            ['customer' => 1, 'title' => 'Dossier - Evanston Pride', 'service_type' => 'dossier', 'status' => 'in_progress', 'sq_ft' => 9, 'quoted_amount' => 295],
            ['customer' => 2, 'title' => 'Couple itinerary - Oak Park Inclusive', 'service_type' => 'couple', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 540],
            ['customer' => 3, 'title' => 'Pride desk - Navarro', 'service_type' => 'pride', 'status' => 'completed', 'sq_ft' => 7, 'quoted_amount' => 450, 'final_amount' => 450],
            ['customer' => 4, 'title' => 'Celebration - Chicago LGBTQ Travel', 'service_type' => 'celebration', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 780, 'final_amount' => 780],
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
                    'notes' => 'Seeded demo job for Prismroute ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dossier - Evanston Pride'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dossier',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why LGBTQ+ Briefs Need Safety Priorities on Day One',
                'excerpt' => 'A generic wishlist skips welcoming hotels.',
                'cover' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prismroute keeps destination filters and hold windows on one Chicago board.",
            ],
            [
                'title' => 'Pride Bookings Fail When Ticket Holds Drift',
                'excerpt' => 'A sticky note is not a parade plan.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pride jobs attach hold expirations before the next booking.",
            ],
            [
                'title' => 'Celebration Trips Need Vendor Contacts Visible',
                'excerpt' => 'Proposal moments should not live in inbox chaos.',
                'cover' => 'https://images.unsplash.com/photo-1581858726788-75bc0f6a952d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Celebration jobs publish vendors and deposit dates.",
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
            ['category' => 'issues', 'title' => 'Welcoming hotel list missing after brief', 'body' => "Open the dossier job, attach vetted hotels, and share with the client."],
            ['category' => 'issues', 'title' => 'Pride lodging hold expiring without deposit noted', 'body' => "Pull the pride desk job, confirm deposit window, and notify the client."],
            ['category' => 'guides', 'title' => 'First LGBTQ+ brief checklist', 'body' => "1. List destinations of interest.
2. Note safety and welcoming priorities.
3. Share travel dates and guest count.
4. Flag pride or celebration needs."],
            ['category' => 'guides', 'title' => 'From brief to wheels-up', 'body' => "Brief.
Dossier.
Itinerary.
Deposits.
Final docs.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create inclusive trips.
3. Schedule briefs.
4. Track concierge credits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: hold status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Concierge credit inventory shows zero mid-pride season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
