<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\DeliveryZone;
use App\Models\RiderProfile;
use App\Models\Service;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;

class OperationalSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::updateOrCreate(['code' => 'LAG-01'], [
            'name' => 'Lekki Main Branch',
            'phone' => '+234 800 000 0001',
            'email' => 'lekki@xlaundry.com',
            'address' => '12 Admiralty Way, Lekki Phase 1',
            'city' => 'Lagos',
            'state' => 'Lagos',
        ]);

        DeliveryZone::updateOrCreate(['name' => 'Lekki / Ajah'], [
            'branch_id' => $branch->id,
            'areas' => ['Lekki Phase 1', 'Ajah', 'Chevron', 'Ikate', 'Sangotedo'],
            'pickup_fee' => 500,
            'delivery_fee' => 700,
            'same_day' => true,
        ]);
        DeliveryZone::updateOrCreate(['name' => 'Victoria Island'], [
            'branch_id' => $branch->id,
            'areas' => ['Victoria Island', 'Ikoyi', 'Oniru'],
            'pickup_fee' => 700,
            'delivery_fee' => 1000,
        ]);

        // Rider profile for the demo rider.
        $rider = User::where('email', 'rider@xlaundry.com')->first();
        if ($rider) {
            RiderProfile::updateOrCreate(['user_id' => $rider->id], [
                'branch_id' => $branch->id,
                'vehicle_type' => 'bike',
                'plate_number' => 'LND-234-XL',
                'is_available' => true,
            ]);
        }

        // A demo order for the demo customer, already in progress.
        $customer = User::where('email', 'customer@xlaundry.com')->first();
        $service = Service::where('slug', 'wash-fold')->first() ?? Service::first();

        if ($customer && $service && $customer->orders()->count() === 0) {
            $order = app(OrderService::class)->create([
                'user_id' => $customer->id,
                'branch_id' => $branch->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'pickup_address' => '5 Chevron Drive, Lekki, Lagos',
                'pickup_date' => now()->addDay()->toDateString(),
                'pickup_time' => '10:00 AM',
                'is_express' => false,
                'payment_method' => 'cash',
                'source' => 'web',
                'items' => [['service_id' => $service->id, 'quantity' => 5]],
            ]);

            $order->transitionTo('pickup_scheduled', 'Pickup scheduled', null);
            if ($rider) {
                $order->update(['rider_id' => $rider->id]);
                $order->transitionTo('rider_assigned', 'Rider assigned to your order', null);
            }
        }
    }
}
