<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\School;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Livewire\Livewire;
use Tests\TestCase;

class EquipmentResourceTest extends TestCase
{
    private School $superAdminSchool;
    private School $schoolA;
    private School $schoolB;
    private User $superAdmin;
    private User $schoolAdminA;
    private User $schoolAdminB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdminSchool = School::factory()->create(['name' => 'Super Admin School']);
        $this->schoolA = School::factory()->create(['name' => 'School A']);
        $this->schoolB = School::factory()->create(['name' => 'School B']);

        $this->superAdmin = User::factory()->create(['school_id' => $this->superAdminSchool->id]);
        $this->superAdmin->assignRole('Super Admin');

        $this->schoolAdminA = User::factory()->create(['school_id' => $this->schoolA->id]);
        $this->schoolAdminA->assignRole('School Admin');

        $this->schoolAdminB = User::factory()->create(['school_id' => $this->schoolB->id]);
        $this->schoolAdminB->assignRole('School Admin');
    }

    public function test_super_admin_can_list_all_equipment(): void
    {
        $equipmentA = Equipment::factory(3)->create(['school_id' => $this->schoolA->id]);
        $equipmentB = Equipment::factory(2)->create(['school_id' => $this->schoolB->id]);

        $this->actingAs($this->superAdmin);

        Livewire::test(ListRecords::class)
            ->assertCanSeeTableRecords($equipmentA)
            ->assertCanSeeTableRecords($equipmentB);
    }

    public function test_school_admin_can_only_see_their_school_equipment(): void
    {
        $equipmentA = Equipment::factory(3)->create(['school_id' => $this->schoolA->id]);
        Equipment::factory(2)->create(['school_id' => $this->schoolB->id]);

        $this->actingAs($this->schoolAdminA);

        Livewire::test(ListRecords::class)
            ->assertCanSeeTableRecords($equipmentA)
            ->assertCanNotSeeTableRecords(
                Equipment::where('school_id', $this->schoolB->id)->get()
            );
    }

    public function test_super_admin_can_create_equipment(): void
    {
        $this->actingAs($this->superAdmin);

        Livewire::test(CreateRecord::class)
            ->fillForm([
                'school_id' => $this->schoolA->id,
                'asset_tag' => 'ASSET-001',
                'name' => 'Dell Laptop',
                'equipment_type' => 'computer',
                'brand' => 'Dell',
                'model' => 'Inspiron 15',
                'serial_number' => 'SN123456',
                'purchase_date' => now()->toDateString(),
                'warranty_expiry' => now()->addYear()->toDateString(),
                'condition' => 'good',
                'status' => 'available',
                'short_description' => 'A good laptop',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Equipment::class, [
            'asset_tag' => 'ASSET-001',
            'name' => 'Dell Laptop',
            'school_id' => $this->schoolA->id,
        ]);
    }

    public function test_school_admin_can_create_equipment_for_their_school(): void
    {
        $this->actingAs($this->schoolAdminA);

        Livewire::test(CreateRecord::class)
            ->fillForm([
                'asset_tag' => 'ASSET-002',
                'name' => 'HP Printer',
                'equipment_type' => 'printer',
                'brand' => 'HP',
                'purchase_date' => now()->toDateString(),
                'condition' => 'good',
                'status' => 'available',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Equipment::class, [
            'asset_tag' => 'ASSET-002',
            'name' => 'HP Printer',
            'school_id' => $this->schoolAdminA->school_id,
        ]);
    }

    public function test_super_admin_can_update_equipment(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolA->id, 'name' => 'Old Name']);

        $this->actingAs($this->superAdmin);

        Livewire::test(EditRecord::class, ['record' => $equipment->id])
            ->fillForm([
                'name' => 'Updated Name',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Equipment::class, [
            'id' => $equipment->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_school_admin_can_update_their_school_equipment(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolA->id, 'name' => 'Old Name']);

        $this->actingAs($this->schoolAdminA);

        Livewire::test(EditRecord::class, ['record' => $equipment->id])
            ->fillForm([
                'name' => 'Updated Name',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Equipment::class, [
            'id' => $equipment->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_school_admin_cannot_update_other_school_equipment(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolB->id]);

        $this->actingAs($this->schoolAdminA);

        // Should not have access to edit other school's equipment
        $this->assertFalse(
            $this->schoolAdminA->can('update', $equipment)
        );
    }

    public function test_soft_deleted_equipment_can_be_restored(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolA->id]);
        $equipment->delete();

        $this->actingAs($this->superAdmin);

        Livewire::test(EditRecord::class, ['record' => $equipment->id])
            ->callAction('restore')
            ->assertNotified();

        $this->assertNotSoftDeleted($equipment);
    }

    public function test_super_admin_can_soft_delete_equipment(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolA->id]);

        $this->actingAs($this->superAdmin);

        Livewire::test(EditRecord::class, ['record' => $equipment->id])
            ->callAction('delete')
            ->assertNotified();

        $this->assertSoftDeleted($equipment);
    }

    public function test_validation_fails_for_duplicate_asset_tag(): void
    {
        $existingEquipment = Equipment::factory()->create([
            'school_id' => $this->schoolA->id,
            'asset_tag' => 'ASSET-001',
        ]);

        $this->actingAs($this->superAdmin);

        Livewire::test(CreateRecord::class)
            ->fillForm([
                'school_id' => $this->schoolA->id,
                'asset_tag' => 'ASSET-001',
                'name' => 'Another Equipment',
                'equipment_type' => 'computer',
                'purchase_date' => now()->toDateString(),
                'condition' => 'good',
                'status' => 'available',
            ])
            ->call('create')
            ->assertHasFormErrors('asset_tag');
    }

    public function test_required_fields_validation(): void
    {
        $this->actingAs($this->superAdmin);

        Livewire::test(CreateRecord::class)
            ->fillForm([
                'asset_tag' => null,
                'name' => null,
                'equipment_type' => null,
                'purchase_date' => null,
                'condition' => null,
                'status' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['asset_tag', 'name', 'equipment_type', 'purchase_date', 'condition', 'status']);
    }

    public function test_school_field_is_hidden_for_school_admin(): void
    {
        $this->actingAs($this->schoolAdminA);

        Livewire::test(CreateRecord::class)
            ->assertFormFieldHidden('school_id');
    }

    public function test_school_admin_cannot_view_deleted_equipment_from_other_schools(): void
    {
        $equipment = Equipment::factory()->create(['school_id' => $this->schoolB->id]);
        $equipment->delete();

        $this->actingAs($this->schoolAdminA);

        // School admin should not be able to restore other school's equipment
        $this->assertFalse(
            $this->schoolAdminA->can('restore', $equipment)
        );
    }
}
