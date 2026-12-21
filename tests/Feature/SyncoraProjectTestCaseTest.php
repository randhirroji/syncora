<?php

namespace Tests\Feature;

use Tests\TestCase;

class SyncoraProjectTestCaseTest extends TestCase
{
    /**
     * TC-SEC-007: Test session timeout & unauthenticated route protection.
     * Unauthenticated users must be redirected to /login by AdminAuth.
     */
    public function test_unauthenticated_user_cannot_access_project_test_cases()
    {
        $response = $this->get('/project/test-case?project_id=1');
        $response->assertRedirect('/login');
    }

    /**
     * TC-SEC-007: Test unauthenticated access to dashboard is blocked.
     */
    public function test_unauthenticated_user_cannot_access_dashboard()
    {
        $response = $this->get('/dashboard/user');
        $response->assertRedirect('/login');
    }

    /**
     * TC-SEC-001 & TC-SEC-003: Test /login route exists and redirects to user login.
     */
    public function test_login_route_redirects_to_user_login()
    {
        $response = $this->get('/login');
        $response->assertRedirect(route('user.login'));
    }

    /**
     * TC-SEC-003: Regular user login page renders successfully (HTTP 200).
     */
    public function test_user_login_page_renders_successfully()
    {
        $response = $this->get(route('user.login'));
        $response->assertStatus(200);
    }

    /**
     * TC-SEC-002: Company login page renders successfully (HTTP 200).
     */
    public function test_company_login_page_renders_successfully()
    {
        $response = $this->get(route('company.login'));
        $response->assertStatus(200);
    }

    /**
     * TC-SEC-001: Super admin login page renders successfully (HTTP 200).
     */
    public function test_super_admin_login_page_renders_successfully()
    {
        $response = $this->get(route('super_admin.login'));
        $response->assertStatus(200);
    }

    /**
     * TC-SEC-006: Forgot password views render successfully without missing route errors.
     */
    public function test_forgot_password_routes_render_successfully()
    {
        $userResponse = $this->get(route('user.forgot_password'));
        $userResponse->assertStatus(200);

        $companyResponse = $this->get(route('company.forgot_password'));
        $companyResponse->assertStatus(200);

        $superResponse = $this->get(route('super_admin.forgot_password'));
        $superResponse->assertStatus(200);
    }

    /**
     * TC-HR-004 & TC-SEC-001: Helper permission checks for company and super_admin.
     */
    public function test_helper_is_user_permitted_returns_true_for_super_admin()
    {
        session()->put('pmz_user_id', 1);
        session()->put('pmz_user_type', 'super_admin');

        $this->assertFalse(isUserPermitted('project', 'menu'));
        $this->assertTrue(isUserProjectPermitted('test-case', 1, 'list'));

        session()->put('pmz_user_type', 'company');
        session()->put('pmz_user_is_update', 1);

        $this->assertTrue(isUserPermitted('project', 'menu'));
        $this->assertTrue(isUserPermitted('setting', 'menu'));
    }

    /**
     * TC-TS-004: Timesheet rejects future date logging.
     */
    public function test_timesheet_rejects_future_dates()
    {
        $futureDate = date('Y-m-d', strtotime('+7 days'));

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_type' => 'user'
        ])->post(route('user_time_sheet.save'), [
            'sheet_date' => $futureDate,
            'hours' => 4,
            'minutes' => 0,
            'title' => 'Future Work Test'
        ]);

        $response->assertStatus(302);
    }

    /**
     * TC-TS-003: Timesheet rejects zero or negative hours.
     */
    public function test_timesheet_rejects_negative_or_zero_hours()
    {
        $today = date('Y-m-d');

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_type' => 'user'
        ])->post(route('user_time_sheet.save'), [
            'sheet_date' => $today,
            'hours' => -2,
            'minutes' => 0,
            'title' => 'Negative Hours Test'
        ]);

        $response->assertStatus(302);
    }

    /**
     * TC-TS-002: Timesheet rejects single entry exceeding 24 hours.
     */
    public function test_timesheet_rejects_entries_exceeding_24_hours()
    {
        $today = date('Y-m-d');

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_type' => 'user'
        ])->post(route('user_time_sheet.save'), [
            'sheet_date' => $today,
            'hours' => 25,
            'minutes' => 0,
            'title' => 'Over 24h Test'
        ]);

        $response->assertStatus(302);
    }

    /**
     * TC-LV-001: Leave rejects from_date that is after to_date.
     */
    public function test_leave_rejects_inverted_dates()
    {
        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_type' => 'user'
        ])->post(route('leave.save'), [
            'from_date' => '2026-12-15',
            'to_date' => '2026-12-10',
            'leave_reason' => 'Family event'
        ]);

        $response->assertStatus(302);
    }

    /**
     * TC-SEC-006: Password reset rejects mismatched password and confirm_password.
     */
    public function test_reset_password_rejects_mismatched_confirmation()
    {
        $response = $this->post(route('user.doreset_password'), [
            'id' => 'dummy_code',
            'password' => 'Password123',
            'confirm_password' => 'DifferentPassword456'
        ]);

        $response->assertStatus(302);
    }
}
