<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\LoanReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PinjamInSystemTest extends TestCase
{
    public function test_landing_page_redirects_to_login_for_guests(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    public function test_student_registration_creates_account_with_role_siswa(): void
    {
        $testEmail = 'siswa.baru@pinjamin.sch.id';
        User::where('email', $testEmail)->orWhere('nis', '9999001')->delete();

        $response = $this->post(route('register'), [
            'name' => 'Testing Siswa Baru',
            'nis' => '9999001',
            'email' => $testEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => $testEmail,
            'role' => 'siswa',
            'nis' => '9999001',
        ]);

        User::where('email', $testEmail)->delete();
    }

    public function test_login_routes_roles_to_correct_dashboards(): void
    {
        // Admin
        $responseAdmin = $this->post(route('login'), [
            'email' => 'admin@pinjamin.sch.id',
            'password' => 'password123',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'));

        // Siswa
        $responseStudent = $this->post(route('login'), [
            'email' => 'siti@pinjamin.sch.id',
            'password' => 'password123',
        ]);
        $responseStudent->assertRedirect(route('student.dashboard'));
    }

    public function test_role_middleware_protects_admin_pages_from_student(): void
    {
        $student = User::where('role', 'siswa')->first();

        $response = $this->actingAs($student)->get(route('admin.dashboard'));
        $response->assertRedirect(route('student.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_category_cannot_be_deleted_if_used_by_items(): void
    {
        $admin = User::where('role', 'admin')->first();
        $category = Category::whereHas('items')->first();

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->id));
        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_end_to_end_loan_approval_and_return_lifecycle(): void
    {
        $admin = User::where('role', 'admin')->first();
        $student = User::where('role', 'siswa')->first();

        // 1. Create a fresh item with stock 5
        $category = Category::first();
        $item = Item::create([
            'category_id' => $category->id,
            'item_name' => 'Unit Test Equipment',
            'item_code' => 'TEST-EQ-001',
            'stock' => 5,
            'condition' => 'Baik',
            'location' => 'Lab Pengujian',
            'description' => 'Untuk pengetesan otomatis alur',
        ]);

        $initialStock = $item->stock;

        // 2. Student submits loan request for 2 units
        $responseLoan = $this->actingAs($student)->post(route('student.loans.store'), [
            'item_id' => $item->id,
            'quantity' => 2,
            'loan_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+3 days')),
            'purpose' => 'Pengetesan alur otomatis pengajuan peminjaman barang.',
        ]);

        $responseLoan->assertRedirect(route('student.loans.history'));
        $loan = Loan::where('user_id', $student->id)->where('status', 'pending')->latest()->first();
        $this->assertNotNull($loan);
        $this->assertEquals('pending', $loan->status);

        // Stock must NOT be deducted yet on pending
        $this->assertEquals($initialStock, $item->fresh()->stock);

        // 3. Admin approves loan
        $responseApprove = $this->actingAs($admin)->post(route('admin.loans.approve', $loan->id));
        $responseApprove->assertSessionHas('success');

        // Status must be approved, approver recorded, and stock decremented by 2
        $loan->refresh();
        $this->assertEquals('approved', $loan->status);
        $this->assertEquals($admin->id, $loan->approved_by);
        $this->assertEquals($initialStock - 2, $item->fresh()->stock);

        // 4. Admin processes return
        $responseReturn = $this->actingAs($admin)->post(route('admin.returns.store', $loan->id), [
            'return_date' => date('Y-m-d'),
            'condition' => 'Baik',
            'notes' => 'Dikembalikan dalam kondisi utuh dan sempurna.',
        ]);

        $responseReturn->assertRedirect(route('admin.returns.index', ['tab' => 'history']));

        // Status must be returned, return record created, and stock restored
        $loan->refresh();
        $this->assertEquals('returned', $loan->status);
        $this->assertNotNull($loan->return);
        $this->assertEquals($admin->id, $loan->return->received_by);
        $this->assertEquals($initialStock, $item->fresh()->stock);

        // Clean up test item and transactions safely
        $loan->return->delete();
        $loan->loanDetails()->delete();
        $loan->delete();
        $item->delete();
    }

    public function test_admin_can_view_loan_detail_and_export_excel_for_items_and_loans(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $loan = Loan::firstOrFail();
        $item = Item::firstOrFail();

        // 1. Detail peminjaman admin harus berhasil (bukan 500 error relasi)
        $responseDetail = $this->actingAs($admin)->get(route('admin.loans.show', $loan->id));
        $responseDetail->assertStatus(200);

        // 2. Halaman data barang & detail barang (barcode) harus berhasil
        $this->actingAs($admin)->get(route('admin.items.index'))->assertStatus(200)->assertSee('item-barcode');
        $this->actingAs($admin)->get(route('admin.items.show', $item->id))->assertStatus(200)->assertSee('detailBarcode');

        // 3. Halaman laporan PDF print-friendly
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200)->assertSee('no-print');

        // 4. Export Excel Data Barang
        $responseItemsExcel = $this->actingAs($admin)->get(route('admin.items.export'));
        $responseItemsExcel->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $responseItemsExcel->headers->get('Content-Type')
        );

        // 5. Export Excel Data Peminjaman
        $responseLoansExcel = $this->actingAs($admin)->get(route('admin.loans.export'));
        $responseLoansExcel->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $responseLoansExcel->headers->get('Content-Type')
        );
    }
}
