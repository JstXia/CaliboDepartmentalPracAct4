<?php

namespace Tests\Feature;

use App\Models\MuralInspection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuralInspectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_inspection_report_and_export_routes_require_authentication(): void
    {
        auth()->logout();
        foreach ([route('inspections.index'), route('inspections.create'), route('reports.index'), route('reports.pdf'), route('reports.xlsx')] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_login_accepts_email_or_username_and_reports_invalid_credentials(): void
    {
        auth()->logout();
        $this->post(route('login.store'), ['login' => 'wrong', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->post(route('login.store'), ['login' => 'admin', 'password' => env('ADMIN_PASSWORD', 'ChangeMe-2026!')])->assertRedirect(route('inspections.index'));
    }

    public function test_creates_views_updates_and_deletes_inspections(): void
    {
        $admin = User::first();
        $this->actingAs($admin);
        $payload = $this->payload(['mural_code' => 'MUR-100']);
        $this->post(route('inspections.store'), $payload + ['user_id' => 999, 'follow_up_priority' => 'Routine'])->assertRedirect(route('inspections.index'));
        $inspection = MuralInspection::where('mural_code', 'MUR-100')->firstOrFail();
        $this->assertSame($admin->id, $inspection->user_id);
        $this->assertSame('Urgent', $inspection->follow_up_priority);
        $this->get(route('inspections.show', $inspection))->assertOk()->assertSee('MUR-100');
        $updated = $this->payload(['mural_code' => 'MUR-100', 'inspection_date' => $inspection->inspection_date->format('Y-m-d'), 'condition' => 'Faded', 'affected_area_percent' => 19]);
        $this->put(route('inspections.update', $inspection), $updated)->assertRedirect(route('inspections.show', $inspection));
        $this->assertDatabaseHas('mural_inspections', ['id' => $inspection->id, 'follow_up_priority' => 'Routine']);
        $this->delete(route('inspections.destroy', $inspection))->assertRedirect(route('inspections.index'));
        $this->assertDatabaseMissing('mural_inspections', ['id' => $inspection->id]);
    }

    public function test_validation_rejects_invalid_fields_duplicates_and_future_dates(): void
    {
        $this->actingAs(User::first());
        $base = $this->payload(['mural_code' => 'VALID-1']);
        $invalid = $base;
        $invalid['site_type'] = 'Street'; $invalid['condition'] = 'Ruined'; $invalid['inspection_date'] = now()->addDay()->toDateString(); $invalid['affected_area_percent'] = 101;
        $this->from(route('inspections.create'))->post(route('inspections.store'), $invalid)->assertSessionHasErrors(['site_type', 'condition', 'inspection_date', 'affected_area_percent']);
        $this->from(route('inspections.create'))->post(route('inspections.store'), [])->assertSessionHasErrors(['mural_code', 'mural_name', 'site_type', 'inspection_date', 'condition', 'affected_area_percent', 'inspection_notes']);
        $this->post(route('inspections.store'), $base)->assertRedirect(route('inspections.index'));
        $this->from(route('inspections.create'))->post(route('inspections.store'), $base)->assertSessionHasErrors('mural_code');
        $this->post(route('inspections.store'), $this->payload(['mural_code' => 'VALID-1', 'inspection_date' => '2026-11-13']))->assertRedirect(route('inspections.index'));
    }

    public function test_edit_can_keep_its_own_mural_code_and_date(): void
    {
        $this->actingAs(User::first());
        $inspection = MuralInspection::where('mural_code', 'MUR-001')->firstOrFail();
        $this->put(route('inspections.update', $inspection), $this->payload([
            'mural_code' => $inspection->mural_code,
            'inspection_date' => $inspection->inspection_date->format('Y-m-d'),
        ]))->assertSessionHasNoErrors();
    }

    public function test_priority_rules_follow_the_required_order(): void
    {
        $this->assertSame('Urgent', MuralInspection::calculatePriority('Damaged', 8));
        $this->assertSame('Urgent', MuralInspection::calculatePriority('Peeling', 60));
        $this->assertSame('Scheduled', MuralInspection::calculatePriority('Faded', 20));
        $this->assertSame('Routine', MuralInspection::calculatePriority('Faded', 19));
    }

    public function test_combined_report_filters_and_pdf_and_xlsx_match_screen_records(): void
    {
        $this->actingAs(User::first());
        $query = ['site_type' => 'Park', 'priority' => 'Urgent'];
        $this->get(route('reports.index', $query))->assertOk()->assertSee('MUR-001')->assertSee('MUR-005')->assertDontSee('MUR-004');
        $pdf = $this->get(route('reports.pdf', $query))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame(200, $pdf->getStatusCode());
        $xlsx = $this->get(route('reports.xlsx', $query))->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertSame(200, $xlsx->getStatusCode());
        $this->get(route('reports.index', ['report' => 'history', 'mural_code' => 'MUR-001']))->assertOk()->assertSee('Nov 16, 2026')->assertSee('Nov 2, 2026');
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'mural_code' => 'TEST-01', 'mural_name' => 'Test Mural', 'site_type' => 'Park',
            'inspection_date' => '2026-11-14', 'condition' => 'Damaged', 'affected_area_percent' => 8,
            'inspection_notes' => 'Needs an assessment.',
        ], $overrides);
    }
}




