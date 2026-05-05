<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'تويوتا', 'logo' => null],
            ['name' => 'هوندا', 'logo' => null],
            ['name' => 'نيسان', 'logo' => null],
            ['name' => 'هيونداي', 'logo' => null],
            ['name' => 'كيا', 'logo' => null],
            ['name' => 'مرسيدس', 'logo' => null],
            ['name' => 'بي إم دبليو', 'logo' => null],
            ['name' => 'أودي', 'logo' => null],
            ['name' => 'فورد', 'logo' => null],
            ['name' => 'شيفروليه', 'logo' => null],
            ['name' => 'مازدا', 'logo' => null],
            ['name' => 'جيب', 'logo' => null],
            ['name' => 'رينو', 'logo' => null],
            ['name' => 'فولكس واجن', 'logo' => null],
            ['name' => 'لاند روفر', 'logo' => null],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        $this->command->info('تم إضافة ' . count($brands) . ' ماركة سيارة بنجاح');
    }
}
