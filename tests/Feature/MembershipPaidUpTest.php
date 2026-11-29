<?php

namespace Tests\Feature;

use App\Http\Controllers\MembershipController;
use App\Models\Applicant;
use App\Models\PaidUp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MembershipPaidUpTest extends TestCase
{
    use RefreshDatabase;

    public function test_applicant_data_accepts_large_encrypted_payloads(): void
    {
        $applicant = Applicant::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'renew',
            'data' => str_repeat('x', 100000),
            'created_at' => now(),
        ]);

        $this->assertDatabaseHas('applicants', [
            'id' => $applicant->id,
        ]);
        $this->assertGreaterThanOrEqual(100000, strlen($applicant->fresh()->data));
    }

    protected function tearDown(): void
    {
        \Carbon\Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_membership_year_uses_the_previous_year_from_january_through_august(): void
    {
        foreach (['2026-01-15', '2026-08-31'] as $date) {
            \Carbon\Carbon::setTestNow($date);
            PaidUp::create(['card' => 123, 'year_paid' => 2025]);

            $this->assertTrue(app(MembershipController::class)->isPaidUpForCurrentMembershipYear(123));

            PaidUp::where('card', 123)->delete();
        }
    }

    public function test_membership_year_uses_the_current_year_from_september_through_december(): void
    {
        foreach (['2026-09-01', '2026-12-31'] as $date) {
            \Carbon\Carbon::setTestNow($date);
            PaidUp::create(['card' => 123, 'year_paid' => 2026]);

            $this->assertTrue(app(MembershipController::class)->isPaidUpForCurrentMembershipYear(123));

            PaidUp::where('card', 123)->delete();
        }
    }

    public function test_it_returns_false_when_the_record_year_does_not_match_or_no_record_exists(): void
    {
        \Carbon\Carbon::setTestNow('2026-09-01');
        PaidUp::create(['card' => 123, 'year_paid' => 2025]);

        $controller = app(MembershipController::class);

        $this->assertFalse($controller->isPaidUpForCurrentMembershipYear(123));
        $this->assertFalse($controller->isPaidUpForCurrentMembershipYear(456));
    }

    public function test_paidpost_returns_paid_status_and_updated_at(): void
    {
        \Carbon\Carbon::setTestNow('2026-11-22');
        DB::table('paidup')->insert([
            'card' => 123,
            'year_paid' => 2026,
            'created_at' => '2026-10-01 09:00:00',
            'updated_at' => '2026-10-15 12:30:00',
        ]);

        $response = $this->postJson(route('membership.paid.post'), ['card' => 123]);

        $response->assertOk()->assertJsonPath('is_paid_up', true);
        $this->assertTrue(
            \Carbon\Carbon::parse($response->json('paid_at'))
                ->equalTo(\Carbon\Carbon::parse('2026-10-15 12:30:00'))
        );
    }

    public function test_paidpost_falls_back_to_created_at_when_updated_at_is_null(): void
    {
        \Carbon\Carbon::setTestNow('2026-11-22');
        DB::table('paidup')->insert([
            'card' => 123,
            'year_paid' => 2026,
            'created_at' => '2026-10-01 09:00:00',
            'updated_at' => null,
        ]);

        $response = $this->postJson(route('membership.paid.post'), ['card' => 123]);

        $response->assertOk()->assertJsonPath('is_paid_up', true);
        $this->assertTrue(
            \Carbon\Carbon::parse($response->json('paid_at'))
                ->equalTo(\Carbon\Carbon::parse('2026-10-01 09:00:00'))
        );
    }

    public function test_paid_page_renders_the_ajax_form_and_result_area(): void
    {
        $this->get(route('membership.paid'))
            ->assertOk()
            ->assertSee('id="paid-status-form"', false)
            ->assertSee('$.ajax', false)
            ->assertSee('id="paid-status"', false);
    }
}
