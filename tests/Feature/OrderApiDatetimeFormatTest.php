<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\EmployeeType;
use App\Models\Order;
use App\Models\OrderCrew;
use App\Models\OrderStatus;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiDatetimeFormatTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_order_detail_api_returns_human_readable_pickup_datetime(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        Carbon::setTestNow(Carbon::parse('2026-11-08 12:00:00', 'Asia/Jakarta'));

        $user = User::factory()->create();
        $position = Position::query()->firstOrCreate(['nama' => 'Driver'], ['key' => 'driver']);
        $division = Division::query()->firstOrCreate(['nama' => 'Royal Ambulance']);
        $type = EmployeeType::query()->firstOrCreate(['nama' => 'Permanent']);
        $status = OrderStatus::query()->firstOrCreate(['name' => 'Ongoing'], ['color' => 'blue']);

        $employee = Employee::create([
            'user_id' => $user->id,
            'position_id' => $position->id,
            'division_id' => $division->id,
            'employee_type_id' => $type->id,
            'nik' => 'NIK-'.uniqid(),
            'full_name' => 'Driver Test',
            'status' => 'active',
            'join_date' => now()->toDateString(),
        ]);

        $order = Order::create([
            'order_number' => 'RA.TIME.001',
            'unit_code' => 'RA02',
            'division_id' => $division->id,
            'order_status_id' => $status->id,
            'customer_name' => 'Bpk. Josh',
            'customer_phone' => '081938279898',
            'pickup_address' => 'Klinik KKP Bandara Soekarno Hatta',
            'destination_address' => 'RS Husada',
            'pickup_datetime' => '2026-11-08 05:35:00',
            'price' => 2250000,
        ]);

        OrderCrew::create([
            'order_id' => $order->id,
            'employee_id' => $employee->id,
            'role' => 'driver',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/orders/'.$order->id)
            ->assertOk()
            ->assertJsonPath('data.pickup_datetime', '08 Nov 2026 05:35');
    }
}
