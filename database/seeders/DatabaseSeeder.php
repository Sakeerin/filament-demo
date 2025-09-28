<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // Create demo customers (mix of business and individual)
        // Clear existing data (optional)
         // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Now we can truncate safely
        $this->command->info('Cleaning existing data...');
        Order::truncate();
        Customer::truncate();
        Product::truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Creating new data...');

        // Create customers first
        $customers = Customer::factory(50)->create();

        // Create products
        Product::factory(30)->create();

        // Create orders with existing customers
        Order::factory(203)->create([
            'customer_id' => fn() => $customers->random()->id,
        ]);

        $this->command->info('Seeding completed successfully!');
        $this->command->info('Created: ' . Customer::count() . ' customers');
        $this->command->info('Created: ' . Product::count() . ' products');  
        $this->command->info('Created: ' . Order::count() . ' orders');
    }
}
