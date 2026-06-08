<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mayak-plaza.ru'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $tenants = [
            ['name' => 'Иван Петров', 'company' => 'ООО «ТехноСтарт»', 'email' => 'petrov@technostart.ru', 'phone' => '+7 (495) 111-22-33', 'inn' => '7701234567', 'type' => 'company', 'status' => 'active'],
            ['name' => 'Мария Сидорова', 'company' => 'ИП Сидорова', 'email' => 'sidorova@mail.ru', 'phone' => '+7 (495) 222-33-44', 'inn' => '7702345678', 'type' => 'individual', 'status' => 'active'],
            ['name' => 'Алексей Козлов', 'company' => 'ООО «МедиаГрупп»', 'email' => 'kozlov@mediagroup.ru', 'phone' => '+7 (495) 333-44-55', 'inn' => '7703456789', 'type' => 'company', 'status' => 'active'],
            ['name' => 'Елена Волкова', 'company' => 'ООО «ФинКонсалт»', 'email' => 'volkova@finconsult.ru', 'phone' => '+7 (495) 444-55-66', 'inn' => '7704567890', 'type' => 'company', 'status' => 'inactive'],
            ['name' => 'Дмитрий Новиков', 'company' => 'ООО «ЛогистикПро»', 'email' => 'novikov@logistik.ru', 'phone' => '+7 (495) 555-66-77', 'inn' => '7705678901', 'type' => 'company', 'status' => 'active'],
        ];

        $tenantModels = collect($tenants)->map(fn ($t) => Tenant::create($t));

        $properties = [
            ['name' => 'Офис А-101', 'number' => 'A-101', 'floor' => 1, 'area' => 45.5, 'price_per_day' => 3500, 'status' => 'occupied', 'description' => 'Светлый офис с панорамными окнами', 'amenities' => ['wifi', 'кондиционер', 'мебель']],
            ['name' => 'Офис А-102', 'number' => 'A-102', 'floor' => 1, 'area' => 32.0, 'price_per_day' => 2800, 'status' => 'available', 'description' => 'Компактный офис для стартапа', 'amenities' => ['wifi', 'кондиционер']],
            ['name' => 'Офис B-201', 'number' => 'B-201', 'floor' => 2, 'area' => 78.0, 'price_per_day' => 5500, 'status' => 'occupied', 'description' => 'Просторный офис open-space', 'amenities' => ['wifi', 'кондиционер', 'кухня', 'переговорная']],
            ['name' => 'Офис B-202', 'number' => 'B-202', 'floor' => 2, 'area' => 55.0, 'price_per_day' => 4200, 'status' => 'available', 'description' => 'Офис с отдельным входом', 'amenities' => ['wifi', 'кондиционер', 'мебель']],
            ['name' => 'Переговорная C-301', 'number' => 'C-301', 'floor' => 3, 'area' => 25.0, 'price_per_day' => 1500, 'status' => 'available', 'description' => 'Переговорная на 12 человек', 'amenities' => ['wifi', 'проектор', 'доска']],
            ['name' => 'Офис C-302', 'number' => 'C-302', 'floor' => 3, 'area' => 60.0, 'price_per_day' => 4800, 'status' => 'reserved', 'description' => 'Угловой офис с видом на город', 'amenities' => ['wifi', 'кондиционер', 'мебель', 'балкон']],
            ['name' => 'Офис D-401', 'number' => 'D-401', 'floor' => 4, 'area' => 90.0, 'price_per_day' => 6500, 'status' => 'occupied', 'description' => 'Премиум офис на верхнем этаже', 'amenities' => ['wifi', 'кондиционер', 'кухня', 'терраса']],
            ['name' => 'Склад E-101', 'number' => 'E-101', 'floor' => 1, 'area' => 120.0, 'price_per_day' => 2000, 'status' => 'maintenance', 'description' => 'Складское помещение', 'amenities' => ['погрузчик', 'охрана']],
        ];

        $propertyModels = collect($properties)->map(fn ($p) => Property::create($p));

        $contracts = [
            ['number' => 'ДГ-2025-001', 'tenant_id' => 1, 'property_id' => 1, 'start_date' => '2025-01-01', 'end_date' => '2025-12-31', 'amount' => 420000, 'extra_services' => 15000, 'extra_services_description' => 'Уборка, охрана', 'status' => 'active'],
            ['number' => 'ДГ-2025-002', 'tenant_id' => 3, 'property_id' => 3, 'start_date' => '2025-03-01', 'end_date' => '2026-02-28', 'amount' => 660000, 'extra_services' => 25000, 'extra_services_description' => 'Парковка, клининг', 'status' => 'active'],
            ['number' => 'ДГ-2025-003', 'tenant_id' => 5, 'property_id' => 7, 'start_date' => '2025-06-01', 'end_date' => '2026-05-31', 'amount' => 780000, 'extra_services' => 30000, 'extra_services_description' => 'Ресепшн, курьер', 'status' => 'active'],
            ['number' => 'ДГ-2024-010', 'tenant_id' => 4, 'property_id' => 2, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'amount' => 336000, 'extra_services' => 0, 'status' => 'expired'],
        ];

        $contractModels = collect($contracts)->map(fn ($c) => Contract::create($c));

        $bookings = [
            ['tenant_id' => 1, 'property_id' => 5, 'contract_id' => 1, 'date' => now()->addDays(2)->toDateString(), 'start_time' => '10:00', 'end_time' => '12:00', 'status' => 'confirmed', 'purpose' => 'Встреча с клиентами'],
            ['tenant_id' => 2, 'property_id' => 5, 'date' => now()->addDays(5)->toDateString(), 'start_time' => '14:00', 'end_time' => '16:00', 'status' => 'pending', 'purpose' => 'Презентация проекта'],
            ['tenant_id' => 3, 'property_id' => 5, 'contract_id' => 2, 'date' => now()->addDays(1)->toDateString(), 'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'confirmed', 'purpose' => 'Собеседование'],
            ['tenant_id' => 1, 'property_id' => 4, 'contract_id' => 1, 'date' => now()->addDays(7)->toDateString(), 'start_time' => '11:00', 'end_time' => '13:00', 'status' => 'pending', 'purpose' => 'Обучение сотрудников'],
        ];

        collect($bookings)->each(fn ($b) => Booking::create($b));

        $payments = [
            ['contract_id' => 1, 'tenant_id' => 1, 'amount' => 35000, 'method' => 'bank_transfer', 'paid_at' => now()->subDays(5)->toDateString(), 'status' => 'completed', 'reference' => 'ПП-001234'],
            ['contract_id' => 1, 'tenant_id' => 1, 'amount' => 35000, 'method' => 'bank_transfer', 'paid_at' => now()->subDays(35)->toDateString(), 'status' => 'completed', 'reference' => 'ПП-001100'],
            ['contract_id' => 2, 'tenant_id' => 3, 'amount' => 55000, 'method' => 'card', 'paid_at' => now()->subDays(10)->toDateString(), 'status' => 'completed', 'reference' => 'TXN-98765'],
            ['contract_id' => 3, 'tenant_id' => 5, 'amount' => 65000, 'method' => 'bank_transfer', 'paid_at' => now()->subDays(3)->toDateString(), 'status' => 'completed', 'reference' => 'ПП-002001'],
            ['contract_id' => 2, 'tenant_id' => 3, 'amount' => 55000, 'method' => 'online', 'paid_at' => now()->subDays(40)->toDateString(), 'status' => 'completed', 'reference' => 'ONL-55443'],
        ];

        collect($payments)->each(fn ($p) => Payment::create($p));
    }
}
