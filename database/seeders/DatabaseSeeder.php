<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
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
                'name' => 'Stormvault Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(813) 555-0100',
            ]
        );
        $admin->assignRole('admin');

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@stormvaultenergy.com'],
            [
                'name' => 'Maya Ortiz',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(813) 555-0101',
            ]
        );
        $manager->assignRole('manager');

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@stormvaultenergy.com'],
            [
                'name' => 'Chris Nolan',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(813) 555-0102',
            ]
        );
        $staff->assignRole('staff');

        $images = config('brand.images');

        $services = [
            [
                'name' => 'Whole-Home Battery Storage',
                'slug' => 'whole-home-battery-storage',
                'tagline' => 'Quiet lithium packs sized for real Florida outages.',
                'summary' => '10–40+ kWh sealed lithium systems with critical-load panels and app monitoring.',
                'body' => "Stormvault sizes your critical-load panel, mounts a weather-appropriate battery cabinet, and walks you through the manufacturer app so storm nights stay quiet.\n\nIdeal for refrigerators, Wi-Fi, medical devices, select lighting, and sump/well circuits.\n\nIncludes optional expansion modules when you want more hours of backup.",
                'image_url' => $images['service_home'],
                'starting_price' => 11500,
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Solar + Storage Pairing',
                'slug' => 'solar-storage-pairing',
                'tagline' => 'Charge from the roof, discharge when the grid drops.',
                'summary' => 'Hybrid inverter pairing for existing or new solar arrays.',
                'body' => "We design AC or DC coupled storage that maximizes self-consumption and backup. Stormvault handles interconnection paperwork and sets modes for Florida utilities.\n\nGreat for homeowners chasing evening rates and multi-hour outage resilience.",
                'image_url' => $images['service_solar'],
                'starting_price' => 8900,
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Light Commercial Storage Cabinets',
                'slug' => 'light-commercial-storage',
                'tagline' => 'Cabinet systems for clinics, shops, and offices.',
                'summary' => 'Floor-standing storage with panel upgrades and commissioning for light commercial sites.',
                'body' => "We inspect your existing service, quote transparent cabinet options, and schedule utility coordination when required.\n\nPair with generator interlocks only when you need extended runtime beyond battery capacity.",
                'image_url' => $images['service_commercial'],
                'starting_price' => 28000,
                'sort_order' => 3,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        Post::query()->updateOrCreate(['slug' => 'battery-vs-generator-tampa'], [
            'title' => 'Home Battery vs Generator for Tampa Storm Season',
            'excerpt' => 'Noise, fuel, runtime, and solar pairing tradeoffs for Gulf Coast homes.',
            'body' => "Portable generators need fuel and produce noise. Most Tampa Bay homeowners want refrigerators, Wi-Fi, and medical devices powered without midnight gas runs—which means a sealed lithium battery on a critical-load panel.\n\nStormvault maps your essential circuits, panel capacity, and solar plans before we mount a single cabinet. We also flag HOA and flood-zone notes early so install week stays predictable.",
            'cover_image' => $images['blog1'],
            'category' => 'planning',
            'author_name' => 'Maya Ortiz',
            'published_at' => now()->subDays(12),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'critical-load-audit-basics'], [
            'title' => 'Critical-Load Audit Basics Before You Buy Storage',
            'excerpt' => 'How Stormvault sizes refrigerators, networking, and medical circuits.',
            'body' => "Skipping the load audit is how batteries drain in two hours or fail inspection. Stormvault documents HVAC, kitchen, and medical circuits so your 10–20 kWh pack covers what matters.\n\nIf capacity is tight, we recommend a subpanel split or expansion modules—not wishful marketing kWh.",
            'cover_image' => $images['blog2'],
            'category' => 'guides',
            'author_name' => 'Stormvault Team',
            'published_at' => now()->subDays(5),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'what-to-expect-install-week'], [
            'title' => 'What to Expect During Battery Install Week',
            'excerpt' => 'Mount, wire, commission, and app setup—day by day.',
            'body' => "Most Stormvault residential installs clear in 1–2 site days after permits. Day one often covers mounting, conduit, and panel work. Next comes inverter pairing, commissioning, and homeowner training on the monitoring app.",
            'cover_image' => $images['blog3'],
            'category' => 'process',
            'author_name' => 'Chris Nolan',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        $kb = [
            [
                'title' => 'Battery app shows offline or zero charge',
                'slug' => 'battery-app-offline-zero-charge',
                'category' => 'common_issues',
                'summary' => 'Wi-Fi, gateway power, and BMS faults.',
                'body' => "Confirm the breaker is on, the cabinet LED status matches the manual, and the home Wi-Fi reaches the gateway. Re-pair the app. If DC contactors never close, Stormvault will recheck torque on terminals and BMS communication.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Runtime shorter than expected',
                'slug' => 'runtime-shorter-than-expected',
                'category' => 'common_issues',
                'summary' => 'Loads may have migrated onto the critical bus.',
                'body' => "If runtime drops when AC or EV charging shares the panel, circuits may have migrated onto the critical-load bus. Do not add loads without a new audit—call Stormvault for a revisit.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Step-by-step: Stormvault install process',
                'slug' => 'step-by-step-stormvault-install',
                'category' => 'guides',
                'summary' => 'From energy consult to commissioning.',
                'body' => "1. Energy consult & load audit\n2. System design & utility interconnection\n3. Permit & equipment order\n4. Mount battery & install inverter/panel work\n5. Commissioning & monitoring setup\n6. Homeowner training & service plan",
                'sort_order' => 1,
            ],
            [
                'title' => 'Homeowner prep checklist for install week',
                'slug' => 'homeowner-prep-install-week',
                'category' => 'guides',
                'summary' => 'Clear wall/garage space and Wi-Fi access.',
                'body' => "Clear the mounting area, secure pets, leave driveway access for delivery, share Wi-Fi credentials for gateway setup, and confirm someone 18+ is home for final training.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Admin manual: logging a new battery job',
                'slug' => 'admin-manual-new-job',
                'category' => 'admin_manual',
                'summary' => 'ERP steps for managers.',
                'body' => "1. Create or select Customer\n2. Add Job with status Estimate\n3. Schedule Appointment (energy consult / load audit)\n4. After approval, move Job to Scheduled and assign lead tech\n5. Create Invoice draft when equipment is ordered\n6. Record Payments as deposits clear",
                'sort_order' => 1,
            ],
            [
                'title' => 'Admin manual: module inventory reorder cues',
                'slug' => 'admin-manual-inventory',
                'category' => 'admin_manual',
                'summary' => 'Keep batteries, inverters, and disconnects stocked.',
                'body' => "Check Products weekly. Reorder when stock_qty falls below 3 for common battery modules or 6 for DC disconnect kits. Tag low stock in notes before hurricane season.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Troubleshooting: AI chat returns FAQ only',
                'slug' => 'troubleshoot-ai-faq-only',
                'category' => 'troubleshooting',
                'summary' => 'Missing API keys fall back to demo knowledge.',
                'body' => "Set OPENAI_API_KEY or GEMINI_API_KEY in .env. Until then, the chatbot answers from Stormvault FAQ content—which is intentional for local demos.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Troubleshooting: invoice balance still open',
                'slug' => 'troubleshoot-invoice-balance',
                'category' => 'troubleshooting',
                'summary' => 'Payments must be logged against the invoice.',
                'body' => "Create a Payment linked to the Invoice. Update amount_paid and status to partial/paid. Jobs can complete while a balance remains—don't confuse status fields.",
                'sort_order' => 2,
            ],
        ];

        foreach ($kb as $article) {
            KnowledgeArticle::query()->updateOrCreate(['slug' => $article['slug']], $article + ['is_published' => true]);
        }

        $products = [
            ['name' => '13.5 kWh Wall Battery Module', 'sku' => 'BAT-WALL-135', 'category' => 'batteries', 'unit_cost' => 5200, 'unit_price' => 8900, 'stock_qty' => 8],
            ['name' => 'Hybrid Inverter 7.6 kW', 'sku' => 'INV-HYB-76', 'category' => 'inverters', 'unit_cost' => 1800, 'unit_price' => 3200, 'stock_qty' => 10],
            ['name' => 'Critical Load Subpanel 100A', 'sku' => 'PNL-CRIT-100', 'category' => 'electrical', 'unit_cost' => 220, 'unit_price' => 480, 'stock_qty' => 14],
            ['name' => 'DC Disconnect Kit', 'sku' => 'DC-DISC-01', 'category' => 'electrical', 'unit_cost' => 65, 'unit_price' => 145, 'stock_qty' => 22],
            ['name' => 'Wall Mount Bracket Set', 'sku' => 'MNT-WALL-01', 'category' => 'hardware', 'unit_cost' => 85, 'unit_price' => 190, 'stock_qty' => 16],
            ['name' => 'Gateway / Monitoring Hub', 'sku' => 'GW-MON-01', 'category' => 'monitoring', 'unit_cost' => 110, 'unit_price' => 240, 'stock_qty' => 20],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + [
                'description' => 'Stormvault shop stock for battery storage installs.',
                'unit' => 'each',
                'is_active' => true,
            ]);
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'lena.brooks@example.com'],
            [
                'name' => 'Lena Brooks',
                'phone' => '(813) 555-0199',
                'address' => '412 Bayshore Blvd',
                'city' => 'Tampa',
                'state' => 'FL',
                'zip' => '33606',
                'notes' => 'Wants 13.5 kWh wall battery with critical-load panel before hurricane season.',
            ]
        );

        $customer2 = Customer::query()->updateOrCreate(
            ['email' => 'derek.nguyen@example.com'],
            [
                'name' => 'Derek Nguyen',
                'phone' => '(727) 555-0177',
                'address' => '8800 Ulmerton Rd',
                'city' => 'Largo',
                'state' => 'FL',
                'zip' => '33771',
            ]
        );

        $job = Job::query()->updateOrCreate(
            ['job_number' => 'SVC-2142'],
            [
                'customer_id' => $customer->id,
                'assigned_to' => $staff->id,
                'title' => 'South Tampa – 13.5 kWh wall storage',
                'description' => '13.5 kWh module, hybrid inverter, critical-load panel, gateway setup.',
                'service_type' => 'battery_install',
                'status' => 'in_progress',
                'priority' => 'high',
                'address' => $customer->address.', '.$customer->city,
                'start_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(4)->toDateString(),
                'estimated_value' => 15800,
                'actual_value' => 0,
            ]
        );

        Job::query()->updateOrCreate(
            ['job_number' => 'SVC-2148'],
            [
                'customer_id' => $customer2->id,
                'assigned_to' => $manager->id,
                'title' => 'Largo – solar + storage pairing consult',
                'service_type' => 'solar_storage',
                'status' => 'estimate',
                'priority' => 'normal',
                'address' => $customer2->address.', '.$customer2->city,
                'start_date' => now()->addDays(10)->toDateString(),
                'due_date' => now()->addDays(20)->toDateString(),
                'estimated_value' => 26500,
            ]
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-7401'],
            [
                'customer_id' => $customer->id,
                'job_id' => $job->id,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(12)->toDateString(),
                'status' => 'partial',
                'subtotal' => 15800,
                'tax' => 0,
                'total' => 15800,
                'amount_paid' => 4800,
                'notes' => 'Deposit received; balance due at commissioning.',
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'DEP-7401'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 4800,
                'method' => 'card',
                'paid_at' => now()->subDays(3)->toDateString(),
                'notes' => 'Project deposit',
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer->id,
                'title' => 'South Tampa mount & commission day',
            ],
            [
                'job_id' => $job->id,
                'assigned_to' => $staff->id,
                'type' => 'install',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(8, 0),
                'ends_at' => now()->addDay()->setTime(16, 0),
                'location' => $customer->address,
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer2->id,
                'title' => 'Site survey – Largo solar+storage',
            ],
            [
                'assigned_to' => $manager->id,
                'type' => 'site_measure',
                'status' => 'scheduled',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => $customer2->address,
            ]
        );

        Setting::setValue('company_name', config('brand.name'));
        Setting::setValue('phone', config('brand.phone'));
        Setting::setValue('email', config('brand.email'));
        Setting::setValue('address', config('brand.address'));
        Setting::setValue('whatsapp', config('brand.whatsapp'));

        $this->call(BusinessOpsSeeder::class);
    }
}