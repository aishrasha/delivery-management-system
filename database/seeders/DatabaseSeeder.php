<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@deliveryms.test'],
            [
                'name' => 'System Admin',
                'role' => 'admin',
                'alert_sound_enabled' => true,
                'password' => Hash::make('password'),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $adminId = DB::table('users')->where('email', 'admin@deliveryms.test')->value('id');

        $clientId = DB::table('clients')->insertGetId([
            'company_name' => 'Oman Eats Group',
            'contact_name' => 'Mariam Al Balushi',
            'email' => 'ops@omaneats.test',
            'phone' => '+96890000001',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $secondClientId = DB::table('clients')->insertGetId([
            'company_name' => 'Market Express',
            'contact_name' => 'Salim Al Harthy',
            'email' => 'dispatch@marketexpress.test',
            'phone' => '+96890000002',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $urbanBrandId = DB::table('brands')->insertGetId([
            'client_id' => $clientId,
            'name' => 'Urban Bites',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $freshBrandId = DB::table('brands')->insertGetId([
            'client_id' => $secondClientId,
            'name' => 'Fresh Basket',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $muscatZoneId = DB::table('zones')->insertGetId([
            'name' => 'Muscat Central',
            'city' => 'Muscat',
            'boundary_points' => json_encode([['lat' => 23.5880, 'lng' => 58.3829], ['lat' => 23.6020, 'lng' => 58.4200]]),
            'base_latitude' => 23.5880,
            'base_longitude' => 58.3829,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $seebZoneId = DB::table('zones')->insertGetId([
            'name' => 'Seeb Coast',
            'city' => 'Seeb',
            'boundary_points' => json_encode([['lat' => 23.6700, 'lng' => 58.1700], ['lat' => 23.7000, 'lng' => 58.2200]]),
            'base_latitude' => 23.6700,
            'base_longitude' => 58.1700,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $branches = [
            DB::table('branches')->insertGetId([
                'brand_id' => $urbanBrandId,
                'zone_id' => $muscatZoneId,
                'name' => 'Qurum Branch',
                'address' => 'Qurum Commercial Area',
                'latitude' => 23.6139,
                'longitude' => 58.4683,
                'operational_settings' => json_encode(['speed_of_service_minutes' => 35, 'accepts_cod' => true]),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]),
            DB::table('branches')->insertGetId([
                'brand_id' => $urbanBrandId,
                'zone_id' => $seebZoneId,
                'name' => 'Seeb Branch',
                'address' => 'Al Mouj Street',
                'latitude' => 23.6245,
                'longitude' => 58.2680,
                'operational_settings' => json_encode(['speed_of_service_minutes' => 40, 'accepts_cod' => true]),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]),
            DB::table('branches')->insertGetId([
                'brand_id' => $freshBrandId,
                'zone_id' => $muscatZoneId,
                'name' => 'Azaiba Outlet',
                'address' => 'Azaiba Market Road',
                'latitude' => 23.5892,
                'longitude' => 58.3820,
                'operational_settings' => json_encode(['speed_of_service_minutes' => 50, 'accepts_cod' => false]),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]),
        ];

        $drivers = [
            DB::table('drivers')->insertGetId(['zone_id' => $muscatZoneId, 'driver_code' => 'DRV-1001', 'name' => 'Ahmed Khan', 'phone' => '+96891110001', 'email' => 'ahmed.driver@test', 'status' => 'in_progress', 'cod_enabled' => true, 'cod_limit' => 150, 'cod_balance' => 92.750, 'is_defaulting' => false, 'created_at' => now(), 'updated_at' => now()]),
            DB::table('drivers')->insertGetId(['zone_id' => $seebZoneId, 'driver_code' => 'DRV-1002', 'name' => 'Bilal Noor', 'phone' => '+96891110002', 'email' => 'bilal.driver@test', 'status' => 'free', 'cod_enabled' => true, 'cod_limit' => 100, 'cod_balance' => 118.400, 'is_defaulting' => true, 'created_at' => now(), 'updated_at' => now()]),
            DB::table('drivers')->insertGetId(['zone_id' => $muscatZoneId, 'driver_code' => 'DRV-1003', 'name' => 'Khalid Said', 'phone' => '+96891110003', 'email' => 'khalid.driver@test', 'status' => 'assigned', 'cod_enabled' => false, 'cod_limit' => 0, 'cod_balance' => 0, 'is_defaulting' => false, 'created_at' => now(), 'updated_at' => now()]),
            DB::table('drivers')->insertGetId(['zone_id' => $seebZoneId, 'driver_code' => 'DRV-1004', 'name' => 'Yusuf Rahman', 'phone' => '+96891110004', 'email' => 'yusuf.driver@test', 'status' => 'break', 'cod_enabled' => true, 'cod_limit' => 120, 'cod_balance' => 24.100, 'is_defaulting' => false, 'created_at' => now(), 'updated_at' => now()]),
        ];

        foreach ($drivers as $index => $driverId) {
            DB::table('vehicles')->insert([
                'driver_id' => $driverId,
                'plate_number' => 'DMS-' . (700 + $index),
                'type' => $index === 2 ? 'car' : 'bike',
                'status' => $index === 3 ? 'maintenance' : 'assigned',
                'last_maintenance_at' => now()->subDays(20 + $index)->toDateString(),
                'next_maintenance_at' => now()->addDays(40 - $index)->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $statuses = ['unassigned', 'assigned', 'in_progress', 'done', 'canceled', 'done', 'done', 'in_progress'];
        foreach ($statuses as $index => $status) {
            $branchId = $branches[$index % count($branches)];
            $brandId = $index % 3 === 2 ? $freshBrandId : $urbanBrandId;
            $activeClientId = $brandId === $freshBrandId ? $secondClientId : $clientId;
            $driverId = $status === 'unassigned' ? null : $drivers[$index % count($drivers)];
            $createdAt = Carbon::now()->subHours(20 - $index);
            $orderId = DB::table('orders')->insertGetId([
                'client_id' => $activeClientId,
                'brand_id' => $brandId,
                'branch_id' => $branchId,
                'driver_id' => $driverId,
                'zone_id' => $index % 2 === 0 ? $muscatZoneId : $seebZoneId,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'customer_name' => ['Fatma', 'Nasser', 'Aisha', 'Omar', 'Noor', 'Hassan', 'Zahra', 'Majid'][$index],
                'customer_phone' => '+96892220' . str_pad((string) $index, 3, '0', STR_PAD_LEFT),
                'delivery_address' => $index % 2 === 0 ? 'Qurum Heights, Muscat' : 'Al Mouj, Seeb',
                'pickup_latitude' => 23.60 + ($index / 1000),
                'pickup_longitude' => 58.36 + ($index / 1000),
                'dropoff_latitude' => 23.62 + ($index / 1000),
                'dropoff_longitude' => 58.40 + ($index / 1000),
                'distance_km' => 2.5 + $index,
                'order_value' => 12.500 + ($index * 3.250),
                'delivery_fee' => 1.200 + ($index * 0.350),
                'driver_earning' => $status === 'done' ? 0.800 + ($index * 0.250) : 0,
                'payment_method' => $index % 3 === 0 ? 'cod' : ($index % 3 === 1 ? 'card' : 'wallet'),
                'cod_amount' => $index % 3 === 0 ? 12.500 + ($index * 3.250) : 0,
                'status' => $status,
                'assigned_at' => $driverId ? $createdAt->copy()->addMinutes(8) : null,
                'picked_up_at' => in_array($status, ['in_progress', 'done'], true) ? $createdAt->copy()->addMinutes(18) : null,
                'delivered_at' => $status === 'done' ? $createdAt->copy()->addMinutes(42) : null,
                'canceled_at' => $status === 'canceled' ? $createdAt->copy()->addMinutes(12) : null,
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]);

            DB::table('order_trace_logs')->insert([
                'order_id' => $orderId,
                'user_id' => $adminId,
                'from_status' => null,
                'to_status' => $status,
                'note' => 'Seeded lifecycle status for demo operations.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $vehicleIds = DB::table('vehicles')->pluck('id', 'driver_id');
        foreach ($drivers as $index => $driverId) {
            DB::table('driver_locations')->insert([
                'driver_id' => $driverId,
                'vehicle_id' => $vehicleIds[$driverId] ?? null,
                'latitude' => 23.59 + ($index / 100),
                'longitude' => 58.30 + ($index / 100),
                'speed_kph' => $index === 1 ? 0 : 34 + $index,
                'recorded_at' => now()->subMinutes($index * 3),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $merchantPricingRuleId = DB::table('pricing_rules')->insertGetId([
            'priceable_type' => 'App\\Models\\Client',
            'priceable_id' => $clientId,
            'model_type' => 'distance_based',
            'fixed_rate' => null,
            'distance_slabs' => json_encode([
                ['from_distance' => 0, 'to_distance' => 3, 'rate' => 1.200],
                ['from_distance' => 3.01, 'to_distance' => 8, 'rate' => 1.900],
                ['from_distance' => 8.01, 'to_distance' => 20, 'rate' => 3.000],
            ]),
            'base_distance_km' => null,
            'base_rate' => null,
            'extra_km_rate' => null,
            'effective_from' => now()->subMonth()->toDateString(),
            'effective_to' => null,
            'version' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $driverPricingRuleId = DB::table('pricing_rules')->insertGetId([
            'priceable_type' => 'App\\Models\\Driver',
            'priceable_id' => $drivers[0],
            'model_type' => 'incremental_distance',
            'fixed_rate' => null,
            'distance_slabs' => null,
            'base_distance_km' => 4,
            'base_rate' => 0.900,
            'extra_km_rate' => 0.180,
            'effective_from' => now()->subMonth()->toDateString(),
            'effective_to' => null,
            'version' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('driver_client_rates')->insert([
            'driver_id' => $drivers[0],
            'client_id' => $clientId,
            'pricing_rule_id' => $driverPricingRuleId,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $doneOrderId = DB::table('orders')->where('status', 'done')->value('id');
        DB::table('pricing_calculation_logs')->insert([
            'order_id' => $doneOrderId,
            'pricing_rule_id' => $merchantPricingRuleId,
            'calculation_for' => 'merchant',
            'inputs' => json_encode(['distance_km' => 5.4, 'model' => 'distance_based']),
            'outputs' => json_encode(['delivery_fee' => 1.900, 'currency' => 'OMR']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('cod_clearances')->insert([
            'driver_id' => $drivers[0],
            'received_by_user_id' => $adminId,
            'amount' => 35.000,
            'reference' => 'CLR-' . now()->format('Ymd') . '-001',
            'note' => 'Partial cash clearance.',
            'cleared_at' => now()->subDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('system_settings')->insert([
            ['key' => 'global_cod_threshold', 'value' => json_encode(['amount' => 150, 'currency' => 'OMR']), 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'new_order_alert', 'value' => json_encode(['sound_enabled' => true, 'channel' => 'dispatch']), 'created_at' => now(), 'updated_at' => now()],
        ]);

        foreach ([
            ['order', 'unassigned', 'assigned', ['admin', 'dispatcher']],
            ['order', 'assigned', 'in_progress', ['admin', 'dispatcher', 'driver']],
            ['order', 'in_progress', 'done', ['admin', 'driver']],
            ['order', 'assigned', 'canceled', ['admin', 'dispatcher']],
        ] as [$module, $from, $to, $roles]) {
            DB::table('workflow_transitions')->insert([
                'module' => $module,
                'from_status' => $from,
                'to_status' => $to,
                'allowed_roles' => json_encode($roles),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('audit_logs')->insert([
            'user_id' => $adminId,
            'action' => 'seeded_delivery_management_system',
            'auditable_type' => 'system',
            'auditable_id' => null,
            'old_values' => null,
            'new_values' => json_encode(['source_document' => 'Delivery Management System specification']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
