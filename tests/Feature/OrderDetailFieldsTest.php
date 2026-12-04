<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\EmployeeType;
use App\Models\Order;
use App\Models\OrderAmbulance;
use App\Models\OrderCrew;
use App\Models\OrderStatus;
use App\Models\OrderTowing;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Support\SuratJalanData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderDetailFieldsTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_keeps_existing_towing_and_ambulance_rows_readable(): void
    {
        $order = $this->makeOrder('RT.OLD.1', 'Royal Towing');
        OrderTowing::create([
            'order_id' => $order->id,
            'car_type' => 'Avanza',
            'car_condition' => 'Mogok',
            'receiver_phone' => '0812111222',
        ]);

        $ambulanceOrder = $this->makeOrder('RA.OLD.1', 'Royal Ambulance');
        OrderAmbulance::create([
            'order_id' => $ambulanceOrder->id,
            'patient_condition' => 'Lemah',
            'medical_needs' => 'Oksigen',
        ]);

        $towing = $order->fresh()->orderTowing;
        $ambulance = $ambulanceOrder->fresh()->orderAmbulance;

        $this->assertSame('Avanza', $towing?->car_type);
        $this->assertNull($towing?->car_color);
        $this->assertNull($towing?->nopol);
        $this->assertNull($towing?->chassis_number);
        $this->assertNull($towing?->receiver_name);
        $this->assertNull($towing?->notes);

        $this->assertSame('Lemah', $ambulance?->patient_condition);
        $this->assertNull($ambulance?->patient_name);
    }

    public function test_can_create_towing_and_ambulance_with_new_nullable_fields(): void
    {
        $user = $this->userWithPermissions(['create-orders', 'view-orders', 'show-orders']);
        $status = OrderStatus::query()->firstOrCreate(['name' => 'Pending'], ['color' => 'yellow']);
        $towing = Division::query()->firstOrCreate(['nama' => 'Royal Towing']);
        $ambulance = Division::query()->firstOrCreate(['nama' => 'Royal Ambulance']);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'division_id' => $towing->id,
                'order_status_id' => $status->id,
                'customer_name' => 'Pemilik Mobil',
                'customer_phone' => '0812000001',
                'pickup_address' => 'Jakarta',
                'destination_address' => 'Depok',
                'pickup_datetime' => now()->format('Y-m-d H:i:s'),
                'price' => 500000,
                'payment_status' => 'UNPAID',
                'car_type' => 'Innova',
                'car_color' => 'Putih',
                'nopol' => 'B 9999 ZZ',
                'chassis_number' => 'CHASSIS-1',
                'receiver_name' => 'Penerima Satu',
                'towing_notes' => 'Kunci di satpam',
            ])
            ->assertRedirect(route('orders.index'));

        $createdTowing = Order::query()->where('order_number', 'like', 'RT.%')->latest('id')->first();
        $this->assertNotNull($createdTowing?->orderTowing);
        $this->assertSame('Putih', $createdTowing->orderTowing->car_color);
        $this->assertSame('B 9999 ZZ', $createdTowing->orderTowing->nopol);
        $this->assertSame('CHASSIS-1', $createdTowing->orderTowing->chassis_number);
        $this->assertSame('Penerima Satu', $createdTowing->orderTowing->receiver_name);
        $this->assertSame('Kunci di satpam', $createdTowing->orderTowing->notes);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'division_id' => $ambulance->id,
                'order_status_id' => $status->id,
                'customer_name' => 'Keluarga Pasien',
                'customer_phone' => '0812000002',
                'pickup_address' => 'Bekasi',
                'destination_address' => 'RS Jakarta',
                'pickup_datetime' => now()->format('Y-m-d H:i:s'),
                'price' => 750000,
                'payment_status' => 'UNPAID',
                'patient_name' => 'Siti Pasien',
            ])
            ->assertRedirect(route('orders.index'));

        $createdAmbulance = Order::query()->where('order_number', 'like', 'RA.%')->latest('id')->first();
        $this->assertNotNull($createdAmbulance?->orderAmbulance);
        $this->assertSame('Siti Pasien', $createdAmbulance->orderAmbulance->patient_name);
        $this->assertNull($createdAmbulance->orderAmbulance->patient_condition);
    }

    public function test_surat_jalan_and_api_expose_new_detail_fields(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrder('RT.NEW.1', 'Royal Towing', [
            'customer_name' => 'Pemilik',
            'customer_phone' => '0812333444',
            'pickup_address' => 'Cibubur',
            'destination_address' => 'Bengkel',
        ]);

        OrderTowing::create([
            'order_id' => $order->id,
            'car_type' => 'Xenia',
            'car_color' => 'Merah',
            'nopol' => 'B 1111 AA',
            'chassis_number' => 'RANGKA-9',
            'receiver_name' => 'Budi Penerima',
            'receiver_phone' => '0812555666',
            'notes' => 'Tolong hati-hati',
        ]);

        $employee = $this->makeEmployee($user, $order->division_id);
        OrderCrew::create([
            'order_id' => $order->id,
            'employee_id' => $employee->id,
            'role' => 'driver',
        ]);

        $data = SuratJalanData::fromOrder($order->fresh());
        $this->assertSame('Merah', $data['warna']);
        $this->assertSame('RANGKA-9', $data['no_rangka']);
        $this->assertSame('B 1111 AA', $data['nopol']);
        $this->assertSame('Budi Penerima', $data['penerima_nama']);
        $this->assertSame('Tolong hati-hati', $data['catatan']);

        Sanctum::actingAs($user);

        $this->getJson('/api/orders/'.$order->id)
            ->assertOk()
            ->assertJsonPath('data.order_towing.car_color', 'Merah')
            ->assertJsonPath('data.order_towing.nopol', 'B 1111 AA')
            ->assertJsonPath('data.order_towing.chassis_number', 'RANGKA-9')
            ->assertJsonPath('data.order_towing.receiver_name', 'Budi Penerima')
            ->assertJsonPath('data.order_towing.notes', 'Tolong hati-hati');

        $ambulanceOrder = $this->makeOrder('RA.NEW.1', 'Royal Ambulance');
        OrderAmbulance::create([
            'order_id' => $ambulanceOrder->id,
            'patient_name' => 'Ani Pasien',
        ]);
        OrderCrew::create([
            'order_id' => $ambulanceOrder->id,
            'employee_id' => $employee->id,
            'role' => 'driver',
        ]);

        $this->getJson('/api/orders/'.$ambulanceOrder->id)
            ->assertOk()
            ->assertJsonPath('data.order_ambulance.patient_name', 'Ani Pasien');
    }

    /**
     * @param  list<string>  $permissions
     */
    private function userWithPermissions(array $permissions): User
    {
        $role = Role::create(['name' => 'tester-'.uniqid()]);
        $permissionIds = [];

        foreach ($permissions as $name) {
            $permissionIds[] = Permission::query()->firstOrCreate(['name' => $name])->id;
        }

        $role->permissions()->attach($permissionIds);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeOrder(string $orderNumber, string $divisionName, array $overrides = []): Order
    {
        $division = Division::query()->firstOrCreate(['nama' => $divisionName]);
        $status = OrderStatus::query()->firstOrCreate(['name' => 'Ongoing'], ['color' => 'blue']);

        return Order::create(array_merge([
            'order_number' => $orderNumber,
            'division_id' => $division->id,
            'order_status_id' => $status->id,
            'customer_name' => 'Customer Test',
            'customer_phone' => '08123456789',
            'pickup_address' => 'Jakarta',
            'destination_address' => 'Bandung',
            'pickup_datetime' => now(),
            'price' => 0,
        ], $overrides));
    }

    private function makeEmployee(User $user, int $divisionId): Employee
    {
        $position = Position::query()->firstOrCreate(['nama' => 'Driver'], ['key' => 'driver']);
        $type = EmployeeType::query()->firstOrCreate(['nama' => 'Permanent']);

        return Employee::create([
            'user_id' => $user->id,
            'position_id' => $position->id,
            'division_id' => $divisionId,
            'employee_type_id' => $type->id,
            'nik' => 'NIK-'.uniqid(),
            'full_name' => 'Driver Test',
            'status' => 'active',
            'join_date' => now()->toDateString(),
        ]);
    }
}
