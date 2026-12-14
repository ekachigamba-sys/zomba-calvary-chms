<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class FinancialReportingTest extends TestCase
{
    protected function admin(): User
    {
        return User::where('email', 'admin@zcfc.org')->firstOrFail();
    }

    public function test_admin_dashboard_renders_financial_widgets(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Giving year to date')
            ->assertSee('Pledges on record')
            ->assertSee('Fund performance')
            ->assertSee('Upcoming events')
            ->assertSee('Latest giving');
    }

    public function test_financial_report_page_renders(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/reports/financial?from=2026-01-01&to=2026-12-13')
            ->assertOk()
            ->assertSee('Financial report')
            ->assertSee('Total income')
            ->assertSee('Income by fund')
            ->assertSee('Income by method')
            ->assertSee('Monthly income')
            ->assertSee('Top donors')
            ->assertSee('Pledge tracker')
            ->assertSee('Pledge register');
    }

    public function test_financial_csv_exports_are_available(): void
    {
        foreach ([
            'financial-summary' => 'Month,Gifts',
            'fund-summary' => 'Fund,Code',
            'pledges' => 'Member,Email',
        ] as $type => $expectedHeader) {
            $response = $this->actingAs($this->admin())
                ->get("/admin/reports/export/{$type}?from=2026-05-01&to=2026-12-13");

            $response->assertOk();
            $this->assertStringContainsString($type, $response->headers->get('content-disposition'));
            $this->assertStringContainsString($expectedHeader, $response->streamedContent());
        }
    }
}
