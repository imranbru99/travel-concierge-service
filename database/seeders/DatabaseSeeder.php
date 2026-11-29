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
                'phone' => '(503) 555-2502',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fernroute.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-2502',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@fernroute.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-2502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fernroute Concierge',
            'company_phone' => '(503) 555-2502',
            'company_email' => 'hello@fernroute.example',
            'whatsapp' => '15035552502',
            'service_area' => 'Portland, Willamette Valley & Pacific Northwest travel concierge corridors',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Trip Brief', 'sku' => 'FR-BRIEF', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Reservation Match Desk', 'sku' => 'FR-RES', 'category' => 'service', 'unit_cost' => 36, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Itinerary Stack', 'sku' => 'FR-ITIN', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'FR-KIT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Lodging Logistics', 'sku' => 'FR-LODGE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Guest Credit Pack', 'sku' => 'FR-GUEST', 'category' => 'supplies', 'unit_cost' => 100, 'unit_price' => 0, 'stock_qty' => 65],
            ['name' => 'Private Concierge Add-On', 'sku' => 'FR-PRIV', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'FR-SUP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ruth Hale', 'email' => 'ruth@example.com', 'phone' => '(503) 555-3501', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
            ['name' => 'Mark Benton', 'email' => 'mark@willclub.example', 'phone' => '(503) 555-3510', 'company' => 'Will Club Travelers', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Elena Vargas', 'email' => 'ops@roseserve.example', 'phone' => '(503) 555-3599', 'company' => 'Rose Serve Collective', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '12725 SW Millikan Way'],
            ['name' => 'Daniel Cho', 'email' => 'daniel.cho@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '605 Main St'],
            ['name' => 'Grace Winters', 'email' => 'grace@fernroutenet.example', 'phone' => '(503) 555-3177', 'company' => 'Fernroute Network', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '920 SE 10th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 195],
            ['customer' => 1, 'title' => 'Reserve - Will Club', 'service_type' => 'reserve', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 340],
            ['customer' => 2, 'title' => 'Itinerary - Rose Serve', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 165],
            ['customer' => 3, 'title' => 'Kit - Cho', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 55, 'final_amount' => 55],
            ['customer' => 4, 'title' => 'Lodge - Fernroute Net', 'service_type' => 'lodge', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Fernroute ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Reserve - Will Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'reserve',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Trip Briefs Need Reservation Windows on Day One',
                'excerpt' => 'A vague city list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fernroute keeps lodging holds and kit counts on one Portland board.",
            ],
            [
                'title' => 'Itinerary Stacks Fail Without Backup Venues',
                'excerpt' => 'A pin alone is not a concierge plan.',
                'cover' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Itinerary jobs attach entry notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose pass counts.',
                'cover' => 'https://images.unsplash.com/photo-1520340357439-bb0c15f49f6b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Reservation cancelled after rooms locked', 'body' => "Open the reservation desk, hold lodging, then update the trip with alternate venues."],
            ['category' => 'issues', 'title' => 'Guest kit short mid-trip', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First concierge brief checklist', 'body' => "1. List dates and cities.
2. Note guest count.
3. Share reservation windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last reservation close', 'body' => "Brief.
Reservation match.
Itinerary stack.
Kit routing.
Lodging logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create concierge trips.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
