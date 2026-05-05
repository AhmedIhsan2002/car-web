<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        // أولاً نحتاج بائع (User) لإضافة السيارات
        $sellerId = DB::table('users')->where('role', 'seller')->value('id');

        if (!$sellerId) {
            // إذا لم يوجد بائع، ننشئ واحد
            $sellerId = DB::table('users')->insertGetId([
                'name' => 'بائع تجريبي',
                'email' => 'seller@test.com',
                'password' => bcrypt('password123'),
                'role' => 'seller',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $cars = [
            [
                'title' => 'تويوتا كامري 2022',
                'description' => 'سيارة بحالة ممتازة، صيانة وكالة، كاملة المواصفات',
                'price' => 25000,  // 25000 دولار = 93750 ريال
                'year' => 2022,
                'mileage' => 45000,
                'fuel_type' => 'بنزين',
                'transmission' => 'أوتوماتيك',
                'color' => 'أبيض',
                'condition' => 'مستعمل',
                'brand_id' => 1, // تويوتا
                'seller_id' => $sellerId,
                'is_sold' => false,
                'views_count' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'هوندا أكورد 2023',
                'description' => 'سيارة فاخرة، قير أوتوماتيك، مكيف قوي',
                'price' => 115000,
                'year' => 2023,
                'mileage' => 15000,
                'fuel_type' => 'بنزين',
                'transmission' => 'أوتوماتيك',
                'color' => 'أسود',
                'condition' => 'جديد',
                'brand_id' => 2, // هوندا
                'seller_id' => $sellerId,
                'is_sold' => false,
                'views_count' => 85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'نيسان باترول 2021',
                'description' => 'سيارة دفع رباعي، جير عادي، فتحة سقف',
                'price' => 180000,
                'year' => 2021,
                'mileage' => 65000,
                'fuel_type' => 'بنزين',
                'transmission' => 'عادي',
                'color' => 'ذهبي',
                'condition' => 'مستعمل',
                'brand_id' => 3, // نيسان
                'seller_id' => $sellerId,
                'is_sold' => false,
                'views_count' => 210,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'هيونداي سوناتا 2023',
                'description' => 'سيارة اقتصادية، قير أوتوماتيك، موفرة للوقود',
                'price' => 85000,
                'year' => 2023,
                'mileage' => 8000,
                'fuel_type' => 'بنزين',
                'transmission' => 'أوتوماتيك',
                'color' => 'فضي',
                'condition' => 'جديد',
                'brand_id' => 4, // هيونداي
                'seller_id' => $sellerId,
                'is_sold' => false,
                'views_count' => 45,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'مرسيدس E300 2022',
                'description' => 'سيارة فخمة، فئة E، كماليات كاملة',
                'price' => 280000,
                'year' => 2022,
                'mileage' => 32000,
                'fuel_type' => 'بنزين',
                'transmission' => 'أوتوماتيك',
                'color' => 'أسود',
                'condition' => 'مستعمل',
                'brand_id' => 6, // مرسيدس
                'seller_id' => $sellerId,
                'is_sold' => false,
                'views_count' => 320,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('cars')->insert($cars);

        $this->command->info('تم إضافة ' . count($cars) . ' سيارة تجريبية بنجاح');
    }
}
