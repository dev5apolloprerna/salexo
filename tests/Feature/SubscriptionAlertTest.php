<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\ExpiredSubscriptionController;
use App\Http\Controllers\HomeController;
use App\Models\Employee;
use App\Models\User;
use App\Support\SubscriptionAlert;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SubscriptionAlertTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('company_client_master', function (Blueprint $table) {
            $table->increments('company_id');
            $table->string('company_name');
            $table->dateTime('subscription_end_date')->nullable();
            $table->boolean('isDeleted')->default(false);
        });

        Schema::create('employee_master', function (Blueprint $table) {
            $table->increments('emp_id');
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('role_id');
            $table->boolean('isCompanyAdmin')->default(false);
            $table->string('emp_name');
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('lead_pipeline_master', function (Blueprint $table) {
            $table->increments('pipeline_id');
            foreach (['pipeline_name', 'slugname', 'admin', 'followup_needed', 'followup_date', 'color', 'icon'] as $column) {
                $table->string($column)->nullable();
            }
            $table->unsignedInteger('company_id');
            $table->timestamps();
        });

        foreach (['lead_master', 'deal_done', 'deal_cancel'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->increments('lead_id');
                $table->unsignedInteger('iCustomerId');
                $table->unsignedInteger('employee_id');
                $table->unsignedInteger('status');
                $table->string('next_followup_date')->nullable();
                $table->boolean('iStatus')->default(true);
                $table->boolean('isDelete')->default(false);
            });
        }

        Carbon::setTestNow('2026-12-28 15:30:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @dataProvider warningDates
     */
    public function test_warning_is_limited_to_the_next_thirty_days(string $endDate, ?int $remainingDays): void
    {
        $this->company(10, 'Client', $endDate);

        $warning = SubscriptionAlert::warningFor(10);

        $this->assertSame($remainingDays, $warning['remaining_days'] ?? null);
    }

    public function warningDates(): array
    {
        return [
            'expired yesterday'       => ['2026-12-27 23:59:59', 0],
            'expires today'           => ['2026-12-28 00:00:00', 0],
            'expires tomorrow'        => ['2026-12-29 00:00:00', 1],
            'thirty days, late time'  => ['2027-01-27 23:59:59', 30],
            'thirty one days'         => ['2027-01-28 00:00:00', null],
        ];
    }

    public function test_warning_contains_expiry_date_and_remaining_days(): void
    {
        $this->company(10, 'Client', '2027-01-07 00:00:00');

        $this->assertSame([
            'is_expired'     => false,
            'expiry_date'    => '07-01-2027',
            'remaining_days' => 10,
            'message'        => 'Your subscription will expire on 07-01-2027. 10 days remaining.',
        ], SubscriptionAlert::warningFor(10));
    }

    public function test_expired_company_gets_an_expired_alert(): void
    {
        $this->company(10, 'Client', '2026-12-03 00:00:00');

        $this->assertSame([
            'is_expired'     => true,
            'expiry_date'    => '03-12-2026',
            'remaining_days' => 0,
            'message'        => 'Your subscription expired on 03-12-2026 (25 days ago). Please renew your subscription.',
        ], SubscriptionAlert::warningFor(10));
    }

    public function test_dashboard_api_returns_the_warning_but_no_expired_count_for_other_companies(): void
    {
        $this->company(10, 'Client', '2027-01-07 00:00:00');
        $this->company(11, 'Expired', '2026-12-01 00:00:00');

        $this->actingAs($this->employee(10), 'employee_api')
            ->postJson('http://localhost/api/employee/lead/pipeline/list')
            ->assertOk()
            ->assertJsonPath('dashboard.followups_count', 0)
            ->assertJsonPath('dashboard.overdue_count', 0)
            ->assertJsonPath('dashboard.subscription_warning.expiry_date', '07-01-2027')
            ->assertJsonPath('dashboard.subscription_warning.remaining_days', 10)
            ->assertJsonPath('dashboard.expired_companies_count', null);
    }

    public function test_apollo_gets_the_expired_count_and_list(): void
    {
        $this->seedExpiredCompanies();
        $apollo = $this->employee(SubscriptionAlert::APOLLO_COMPANY_ID);

        $this->actingAs($apollo, 'employee_api')
            ->postJson('http://localhost/api/employee/lead/pipeline/list')
            ->assertOk()
            ->assertJsonPath('dashboard.subscription_warning', null)
            ->assertJsonPath('dashboard.expired_companies_count', 2);

        $this->postJson('http://localhost/api/employee/subscription/expired/list')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('count', 2)
            ->assertJsonPath('data', [
                ['company_id' => 11, 'company_name' => 'Expired Yesterday', 'expiry_date' => '27-12-2026', 'days_since_expiry' => 1],
                ['company_id' => 12, 'company_name' => 'Expired Earlier', 'expiry_date' => '28-11-2026', 'days_since_expiry' => 30],
            ]);
    }

    public function test_expired_list_api_is_denied_to_other_companies_and_guests(): void
    {
        $this->seedExpiredCompanies();

        $this->postJson('http://localhost/api/employee/subscription/expired/list')->assertUnauthorized();

        $this->actingAs($this->employee(10), 'employee_api')
            ->postJson('http://localhost/api/employee/subscription/expired/list')
            ->assertForbidden()
            ->assertJsonMissingPath('data');
    }

    public function test_super_admin_pages_reject_guests_and_company_logins(): void
    {
        foreach (['home', 'admin/subscription/expired'] as $path) {
            $this->get("http://localhost/{$path}")->assertRedirect(route('login'));
        }

        // Signed in on the company guard only, as after a company login.
        $this->app['auth']->guard('web_employees')->setUser($this->employee(SubscriptionAlert::APOLLO_COMPANY_ID));
        $this->get('http://localhost/admin/subscription/expired')->assertRedirect(route('login'));
    }

    public function test_super_admin_dashboard_count_matches_the_list(): void
    {
        $this->seedExpiredCompanies();
        $admin = new User(['id' => 1, 'name' => 'Super Admin', 'role_id' => 1]);

        $this->actingAs($admin, 'web');

        $this->assertSame(2, app(HomeController::class)->index()->getData()['expiredCompaniesCount']);
        $this->assertSame(
            ['Expired Yesterday', 'Expired Earlier'],
            app(ExpiredSubscriptionController::class)->index()->getData()['companies']->pluck('company_name')->all()
        );
    }

    private function seedExpiredCompanies(): void
    {
        $this->company(SubscriptionAlert::APOLLO_COMPANY_ID, 'Apollo', '2027-12-01 00:00:00');
        $this->company(10, 'Expires Today', '2026-12-28 00:00:00');
        $this->company(11, 'Expired Yesterday', '2026-12-27 18:00:00');
        $this->company(12, 'Expired Earlier', '2026-11-28 00:00:00');
        $this->company(13, 'Deleted Company', '2026-11-28 00:00:00', true);
    }

    private function company(int $id, string $name, string $endDate, bool $deleted = false): void
    {
        DB::table('company_client_master')->insert([
            'company_id'            => $id,
            'company_name'          => $name,
            'subscription_end_date' => $endDate,
            'isDeleted'             => $deleted,
        ]);
    }

    private function employee(int $companyId): Employee
    {
        return Employee::create([
            'company_id'     => $companyId,
            'role_id'        => 2,
            'isCompanyAdmin' => true,
            'emp_name'       => 'Test Employee',
            'password'       => 'not-used',
        ]);
    }
}
