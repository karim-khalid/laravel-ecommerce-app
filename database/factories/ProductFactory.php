<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $products = [
        'Wireless Bluetooth Headphones', 'Stainless Steel Water Bottle', 'Organic Cotton T-Shirt',
        'Smartphone Tripod Stand', 'Leather Messenger Bag', 'Mechanical Gaming Keyboard',
        'USB-C Charging Cable', 'Running Shoes', 'Yoga Mat', 'Kindle Paperwhite',
        'Noise Cancelling Earbuds', 'Portable Power Bank', 'Desk Lamp LED',
        'Cast Iron Skillet', 'French Press Coffee Maker', 'Bamboo Cutting Board',
        'Electric Kettle', 'Stainless Steel Tumbler', 'Scented Candle Set',
        'Board Game Collection', 'Resistance Bands Set', 'Dumbbell Set 20lb',
        'Hiking Backpack 40L', 'Insulated Lunch Bag', 'Sunglasses Polarized',
        'Canvas Wall Art', 'Throw Blanket Soft', 'Memory Foam Pillow',
        'Robot Vacuum Cleaner', 'Air Fryer Oven', 'Instant Pot Duo',
        'Espresso Machine', 'Stand Mixer', 'Food Processor',
        'Blender Smoothie Maker', 'Toaster 4 Slice', 'Slow Cooker',
        'Hand Mixer Electric', 'Immersion Blender', 'Coffee Grinder Burr',
        'Electric Toothbrush', 'Hair Dryer Ionic', 'Straightening Iron',
        'Electric Shaver', 'Beard Trimmer Kit', 'Nail Polish Set',
        'Vitamin C Serum', 'Moisturizer Face Cream', 'Sunscreen SPF 50',
        'Lip Balm Set', 'Perfume Eau de Parfum', 'Essential Oil Diffuser',
        'Weighted Blanket 15lb', 'Whiteboard Magnetic', 'Standing Desk Converter',
        'Office Chair Ergonomic', 'Monitor Stand Riser', 'Laptop Sleeve 15in',
        'Wireless Mouse Ergonomic', 'Webcam 1080p HD', 'LED Strip Lights',
        'Smart Plug WiFi', 'Smart Thermostat', 'Security Camera Indoor',
        'Video Doorbell', 'Smoke Detector Alarm', 'Fitness Tracker Watch',
        'Phone Case Shockproof', 'Screen Protector Tempered Glass', 'Tablet Stand Adjustable',
        'Car Phone Mount', 'Dash Cam 4K', 'Jump Starter Battery',
        'Tire Inflator Portable', 'Car Vacuum Cleaner', 'Nintendo Switch OLED',
        'PS5 Controller', 'Xbox Wireless Headset', 'Gaming Chair Racing Style',
        'HDMI Cable 6ft', 'Ethernet Cable 50ft', 'Surge Protector Power Strip',
        'Wall Charger Fast', 'Wireless Charger Pad', 'External SSD 1TB',
        'USB Flash Drive 128GB', 'Micro SD Card 256GB', 'Mouse Pad Extended',
        'Wrist Rest Gel', 'Book Stand Adjustable', 'Desk Organizer Bamboo',
        'File Cabinet Mobile', 'Safe Box Digital', 'Tool Kit 150pc',
        'Tape Measure 25ft', 'Flashlight LED Rechargeable', 'Umbrella Windproof',
        'Backpack Laptop 17in', 'Travel Duffel Bag', 'Suitcase Set Hardshell',
        'Passport Holder RFID', 'Luggage Tag Set', 'Travel Pillow Memory Foam',
    ];

    public function definition(): array
    {
        $name = fake()->unique()->randomElement(static::$products);

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
            'price' => fake()->randomFloat(2, 10, 1000),
            'stock' => fake()->numberBetween(0, 100),
            'image' => "https://picsum.photos/seed/" . str($name)->slug() . "/640/480",
        ];
    }
}
