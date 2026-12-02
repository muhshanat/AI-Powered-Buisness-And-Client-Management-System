<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Role;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedRoles();
            $this->seedSettings();
            $this->seedAdmins();

            $superAdmin = User::factory()->create([
                'name' => 'Super Admin',
                'email' => 'admin@aicm.test',
                'password' => 'password',
                'role' => 'super_admin',
            ]);

            $owner = User::factory()->create([
                'name' => 'Demo Owner',
                'email' => 'owner@aicm.test',
                'password' => 'password',
                'role' => 'organization',
            ]);

            $staff = User::factory()->create([
                'name' => 'Demo Staff',
                'email' => 'staff@aicm.test',
                'password' => 'password',
                'role' => 'organization',
            ]);

            User::factory()->create([
                'name' => 'Demo Customer',
                'email' => 'customer@aicm.test',
                'password' => 'password',
                'role' => 'customer',
            ]);

            $organization = Organization::create([
                'name' => 'Demo Commerce BD',
                'email' => 'hello@democommerce.test',
                'phone' => '+8801711002200',
                'website' => 'https://democommerce.test',
                'address' => '12 Gulshan Avenue, Dhaka',
                'description' => 'Demo store for products, bookings, and inbox conversations.',
                'status' => 'approved',
            ]);

            $organization->users()->attach($owner->id, [
                'organization_role' => 'owner',
                'is_active' => true,
            ]);

            $organization->users()->attach($staff->id, [
                'organization_role' => 'staff',
                'is_active' => true,
            ]);

            Organization::create([
                'name' => 'Pending Organics',
                'email' => 'pending@organics.test',
                'phone' => '+8801811223344',
                'website' => 'https://pendingorganics.test',
                'address' => 'Banani, Dhaka',
                'description' => 'Awaiting admin approval.',
                'status' => 'pending',
            ]);

            $products = $this->seedProducts($organization);
            $services = $this->seedServices($organization);
            $this->seedOrders($organization, $products);
            $this->seedAppointments($organization, $services);
            $this->seedConversations($organization);

            unset($superAdmin);
        });
    }

    private function seedRoles(): void
    {
        Role::create([
            'name' => 'Admin',
            'description' => 'Full admin panel access except super-admin-only tools.',
            'permissions' => [
                'organizations.view',
                'organizations.create',
                'organizations.edit',
                'organizations.delete',
                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.delete',
                'admins.view',
                'admins.create',
                'admins.edit',
                'admins.delete',
            ],
        ]);

        Role::create([
            'name' => 'Support',
            'description' => 'Can view organizations and admins.',
            'permissions' => [
                'organizations.view',
                'admins.view',
            ],
        ]);
    }

    private function seedAdmins(): void
    {
        $admins = [
            [
                'name' => 'Panel Admin',
                'email' => 'panel@aicm.test',
            ],
            [
                'name' => 'Support Admin',
                'email' => 'support-admin@aicm.test',
            ],
        ];

        foreach ($admins as $admin) {
            Admin::create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => Hash::make('password'),
            ]);

            User::factory()->create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => 'password',
                'role' => 'Admin',
            ]);
        }
    }

    private function seedSettings(): void
    {
        Setting::create([
            'key' => 'app_tagline',
            'value' => 'AI Customer Management demo workspace',
        ]);

        Setting::create([
            'key' => 'support_email',
            'value' => 'support@aicm.test',
        ]);
    }

    /**
     * @return list<Product>
     */
    private function seedProducts(Organization $organization): array
    {
        $catalog = [
            [
                'name' => 'Wireless Earbuds Pro',
                'slug' => 'wireless-earbuds-pro',
                'description' => 'Noise-cancelling earbuds with 24h battery life.',
                'price' => 3499.00,
                'stock' => 42,
                'brand' => 'SoundWave',
                'sku' => 'SW-EAR-001',
                'featured' => true,
                'categories' => ['Electronics', 'Audio'],
                'tags' => ['wireless', 'bluetooth'],
            ],
            [
                'name' => 'Organic Green Tea',
                'slug' => 'organic-green-tea',
                'description' => 'Premium Bangladeshi green tea, 250g pack.',
                'price' => 450.00,
                'stock' => 120,
                'brand' => 'Leaf & Co',
                'sku' => 'LC-TEA-250',
                'featured' => false,
                'categories' => ['Grocery', 'Beverages'],
                'tags' => ['organic', 'tea'],
            ],
            [
                'name' => 'Canvas Tote Bag',
                'slug' => 'canvas-tote-bag',
                'description' => 'Reusable tote bag for everyday shopping.',
                'price' => 799.00,
                'stock' => 65,
                'brand' => 'Urban Carry',
                'sku' => 'UC-TOTE-01',
                'featured' => true,
                'categories' => ['Accessories'],
                'tags' => ['bag', 'eco'],
            ],
        ];

        $products = [];

        foreach ($catalog as $item) {
            $products[] = Product::create([
                ...$item,
                'organization_id' => $organization->id,
                'status' => 'active',
                'purchasable' => true,
                'is_draft' => false,
                'source_published' => true,
            ]);
        }

        return $products;
    }

    /**
     * @return list<Service>
     */
    private function seedServices(Organization $organization): array
    {
        $catalog = [
            [
                'name' => 'Product Consultation',
                'slug' => 'product-consultation',
                'description' => '30-minute guidance for choosing the right product.',
                'price' => 500.00,
                'duration' => 30,
            ],
            [
                'name' => 'Home Delivery Setup',
                'slug' => 'home-delivery-setup',
                'description' => 'On-site setup and quick walkthrough.',
                'price' => 1200.00,
                'duration' => 60,
            ],
        ];

        $services = [];

        foreach ($catalog as $item) {
            $services[] = Service::create([
                ...$item,
                'organization_id' => $organization->id,
                'status' => 'active',
            ]);
        }

        return $services;
    }

    /**
     * @param  list<Product>  $products
     */
    private function seedOrders(Organization $organization, array $products): void
    {
        $order = Order::create([
            'organization_id' => $organization->id,
            'order_number' => 'ORD-DEMO-1001',
            'customer_name' => 'Rahim Uddin',
            'customer_email' => 'rahim@example.com',
            'customer_phone' => '+8801911223344',
            'delivery_address' => 'House 8, Road 5, Dhanmondi, Dhaka',
            'subtotal' => 4298.00,
            'delivery_charge' => 80.00,
            'total_amount' => 4378.00,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'confirmed',
            'notes' => 'Call before delivery.',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $products[0]->id,
            'product_name' => $products[0]->name,
            'quantity' => 1,
            'unit_price' => $products[0]->price,
            'total_price' => $products[0]->price,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $products[2]->id,
            'product_name' => $products[2]->name,
            'quantity' => 1,
            'unit_price' => $products[2]->price,
            'total_price' => $products[2]->price,
        ]);

        Order::create([
            'organization_id' => $organization->id,
            'order_number' => 'ORD-DEMO-1002',
            'customer_name' => 'Nusrat Jahan',
            'customer_email' => 'nusrat@example.com',
            'customer_phone' => '+8801712345678',
            'delivery_address' => 'Flat B2, Mirpur DOHS, Dhaka',
            'subtotal' => 450.00,
            'delivery_charge' => 60.00,
            'total_amount' => 510.00,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'status' => 'delivered',
            'notes' => null,
        ])->items()->create([
            'product_id' => $products[1]->id,
            'product_name' => $products[1]->name,
            'quantity' => 1,
            'unit_price' => $products[1]->price,
            'total_price' => $products[1]->price,
        ]);
    }

    /**
     * @param  list<Service>  $services
     */
    private function seedAppointments(Organization $organization, array $services): void
    {
        Appointment::create([
            'organization_id' => $organization->id,
            'service_id' => $services[0]->id,
            'appointment_number' => 'APT-DEMO-2001',
            'service_name' => $services[0]->name,
            'service_price' => $services[0]->price,
            'customer_name' => 'Karim Hasan',
            'customer_email' => 'karim@example.com',
            'customer_phone' => '+8801611122233',
            'appointment_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'status' => 'confirmed',
            'notes' => 'Prefers Bangla consultation.',
        ]);

        Appointment::create([
            'organization_id' => $organization->id,
            'service_id' => $services[1]->id,
            'appointment_number' => 'APT-DEMO-2002',
            'service_name' => $services[1]->name,
            'service_price' => $services[1]->price,
            'customer_name' => 'Sadia Akter',
            'customer_email' => 'sadia@example.com',
            'customer_phone' => '+8801512345678',
            'appointment_date' => now()->addDays(5)->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '16:00:00',
            'status' => 'pending',
            'notes' => null,
        ]);
    }

    private function seedConversations(Organization $organization): void
    {
        $conversation = Conversation::create([
            'organization_id' => $organization->id,
            'public_token' => Str::random(64),
            'customer_name' => 'Farhan Ahmed',
            'customer_email' => 'farhan@example.com',
            'customer_phone' => '+8801919988776',
            'subject' => 'Order delivery timing',
            'channel' => 'website',
            'status' => 'open',
            'last_message_at' => now()->subMinutes(12),
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'customer',
            'message' => 'Hi, can I get my order delivered tomorrow evening?',
            'read_at' => now()->subMinutes(10),
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'organization',
            'message' => 'Yes, we can schedule delivery between 6–8 PM tomorrow.',
            'read_at' => null,
        ]);

        Conversation::create([
            'organization_id' => $organization->id,
            'public_token' => Str::random(64),
            'customer_name' => 'Messenger Guest',
            'customer_email' => null,
            'customer_phone' => null,
            'messenger_sender_id' => 'demo_messenger_001',
            'subject' => 'Product availability',
            'channel' => 'facebook',
            'status' => 'closed',
            'last_message_at' => now()->subDay(),
        ])->messages()->create([
            'sender_type' => 'customer',
            'message' => 'Is the tote bag still in stock?',
            'read_at' => now()->subDay(),
        ]);
    }
}
