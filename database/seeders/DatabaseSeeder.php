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
                'phone' => '(828) 555-0179',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@frostboughtrees.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0179',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'fields@frostboughtrees.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0179',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Frostbough Tree Farm',
            'company_phone' => '(828) 555-0179',
            'company_email' => 'hello@frostboughtrees.example',
            'whatsapp' => '18285550179',
            'service_area' => 'Banner Elk, Boone, Blowing Rock & High Country wholesale',
            'tax_rate' => '6.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fraser Fir 6–7 ft', 'sku' => 'TREE-FF-67', 'category' => 'product', 'unit_cost' => 18.0, 'unit_price' => 65.0, 'stock_qty' => 400],
            ['name' => 'Fraser Fir 7–8 ft', 'sku' => 'TREE-FF-78', 'category' => 'product', 'unit_cost' => 22.0, 'unit_price' => 85.0, 'stock_qty' => 280],
            ['name' => 'Canaan Fir 5–6 ft', 'sku' => 'TREE-CF-56', 'category' => 'product', 'unit_cost' => 15.0, 'unit_price' => 55.0, 'stock_qty' => 200],
            ['name' => 'Fresh Wreath 24 in', 'sku' => 'WR-24', 'category' => 'product', 'unit_cost' => 8.0, 'unit_price' => 28.0, 'stock_qty' => 120],
            ['name' => 'Baling Net Roll', 'sku' => 'SUP-NET', 'category' => 'supplies', 'unit_cost' => 12.0, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Tree Stand Loaner', 'sku' => 'EQ-STAND', 'category' => 'equipment', 'unit_cost' => 2.0, 'unit_price' => 10.0, 'stock_qty' => 40],
            ['name' => 'Wagon Ride Ticket', 'sku' => 'WAGON-TKT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 8.0, 'stock_qty' => 999],
            ['name' => 'Wholesale Lot Mix (10)', 'sku' => 'WS-LOT-10', 'category' => 'service', 'unit_cost' => 120.0, 'unit_price' => 380.0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Boone', 'state' => 'NC', 'zip' => '28607', 'address' => '310 King St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@highcountrylots.com', 'phone' => '(828) 555-3310', 'company' => 'High Country Lots', 'city' => 'Banner Elk', 'state' => 'NC', 'zip' => '28604', 'address' => '100 Main St'],
            ['name' => 'Priya Singh', 'email' => 'ops@blowingrockinn.com', 'phone' => '(828) 555-3399', 'company' => 'Blowing Rock Inn', 'city' => 'Blowing Rock', 'state' => 'NC', 'zip' => '28605', 'address' => '50 Main St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Newland', 'state' => 'NC', 'zip' => '28657', 'address' => '220 Pineola St'],
            ['name' => 'Grace Kim', 'email' => 'grace@oakandpine.org', 'phone' => '(828) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Boone', 'state' => 'NC', 'zip' => '28607', 'address' => '450 Faculty St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Choose-and-cut — Ortiz family Saturday', 'service_type' => 'choose_cut', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Wholesale lot — High Country Lots', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 3200],
            ['customer' => 2, 'title' => 'Wagon + wreath — Inn guests', 'service_type' => 'wagon', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 240],
            ['customer' => 3, 'title' => 'Pre-cut weekend restock', 'service_type' => 'precut', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Baling crew — peak Saturday', 'service_type' => 'baling', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Frostbough ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.75/100), 2) : 0,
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
            ['title' => 'Choose-and-cut — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'choose_cut',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale load — High Country'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Pick a Fir That Fits Your Ceiling',
                'excerpt' => 'Measure twice, cut once — and leave room for the star.',
                'cover' => 'https://images.unsplash.com/photo-1512386233331-f023884a92db?auto=format&fit=crop&w=1200&q=80',
                'body' => "Frostbough tags height bands in the field so families match living-room ceilings before the saw comes out.",
            ],
            [
                'title' => 'Keeping Your Tree Fresh After the Mountain Drive',
                'excerpt' => 'Water early, recut the butt, and skip heat vents.',
                'cover' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1200&q=80',
                'body' => "We bale carefully and remind guests to recut an inch at home and water within the first hour.",
            ],
            [
                'title' => 'Wholesale Mix Tips for Church Lots',
                'excerpt' => 'Balance 6–7 and 7–8 foot bands for faster sell-through.',
                'cover' => 'https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1200&q=80',
                'body' => "Frostbough documents height mixes on wholesale orders so lot managers know what arrives on the truck.",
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
            ['category' => 'issues', 'title' => 'Reservation no-show on peak Saturday', 'body' => "1. Release the slot after grace window.
2. Offer walk-ins from waitlist.
3. Note no-show on customer record.
4. Adjust wagon capacity."],
            ['category' => 'issues', 'title' => 'Pre-cut lot running thin by noon', 'body' => "Pull from wholesale hold if contracts allow, restage heights, and update ERP counts."],
            ['category' => 'guides', 'title' => 'Family prep for choose-and-cut', 'body' => "1. Measure ceiling height.
2. Bring gloves and roof straps.
3. Arrive with reservation code.
4. Plan for mud boots."],
            ['category' => 'guides', 'title' => 'From field tag to loaded car', 'body' => "Pick.
Cut.
Shake.
Bale.
Pay.
Load."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/buyers.
2. Create a visit or wholesale job.
3. Schedule cut days and loads.
4. Track trees and wreaths.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: field and baling records."],
            ['category' => 'troubleshoot', 'title' => 'Tree stock shows zero but fields still tagged', 'body' => "Reconcile choose-and-cut scans vs physical tags. Adjust after afternoon count."],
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
