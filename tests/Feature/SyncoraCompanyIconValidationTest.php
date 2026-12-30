<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraCompanyIconValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('alt_email')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('contact')->nullable();
            $table->integer('alt_country_id')->nullable();
            $table->string('alt_contact')->nullable();
            $table->string('person_title')->nullable();
            $table->string('person_first_name')->nullable();
            $table->string('person_middle_name')->nullable();
            $table->string('person_last_name')->nullable();
            $table->integer('person_role')->nullable();
            $table->date('valid_till')->nullable();
            $table->integer('business_type_id')->nullable();
            $table->string('industry')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->date('dl_exp_date')->nullable();
            $table->string('verification_code')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('business_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('phonecode')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->timestamps();
        });

        Schema::create('email_footers', function (Blueprint $table) {
            $table->increments('id');
            $table->text('content')->nullable();
            $table->timestamps();
        });

        DB::table('companies')->insert([
            'id' => 11,
            'name' => 'Icon Corp',
            'email' => 'icon@example.com',
            'valid_till' => now()->addYear()->toDateString(),
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);
    }

    private function companySession(): array
    {
        return [
            'pmz_user_id' => 11,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 11,
        ];
    }

    public function test_company_official_renders_image_only_accept_and_validation_script(): void
    {
        $response = $this->withSession($this->companySession())->get('/company/official');

        $response->assertStatus(200);
        $response->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $response->assertSee('Allowed formats: JPG, PNG, GIF, BMP', false);
        $response->assertSee('validateCompanyIconFile', false);
    }

    public function test_update_company_icon_rejects_csv_and_non_allowed_formats_without_gd_exception(): void
    {
        $csvFile = UploadedFile::fake()->createWithContent('sample.csv', "col1,col2\nval1,val2\n");

        $response = $this->withSession($this->companySession())
            ->post('/update-company-icon', ['logo' => $csvFile]);

        $response->assertRedirect(route('company.official'));
        $response->assertSessionHasErrors('logo');
        $this->assertNull(DB::table('companies')->where('id', 11)->value('logo'));

        $webpFile = UploadedFile::fake()->create('icon.webp', 10, 'image/webp');
        $webpResponse = $this->withSession($this->companySession())
            ->post('/update-company-icon', ['logo' => $webpFile]);

        $webpResponse->assertRedirect(route('company.official'));
        $webpResponse->assertSessionHasErrors('logo');
        $this->assertNull(DB::table('companies')->where('id', 11)->value('logo'));

        $emptyResponse = $this->withSession($this->companySession())
            ->post('/update-company-icon', []);

        $emptyResponse->assertRedirect(route('company.official'));
        $emptyResponse->assertSessionHasErrors('logo');
    }

    public function test_update_company_icon_accepts_valid_png_and_cleans_up(): void
    {
        $pngFile = UploadedFile::fake()->image('company-icon.png', 120, 120);

        $response = $this->withSession($this->companySession())
            ->post('/update-company-icon', ['logo' => $pngFile]);

        $response->assertRedirect(route('company.official'));
        $response->assertSessionHasNoErrors();

        $savedLogo = DB::table('companies')->where('id', 11)->value('logo');
        $this->assertNotEmpty($savedLogo);
        $this->assertStringEndsWith('.png', $savedLogo);

        @unlink(public_path('uploads/company/' . $savedLogo));
        @unlink(public_path('uploads/company/thumbnail/' . $savedLogo));
    }

    private function adminSession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_name' => 'Super Admin',
        ];
    }

    public function test_companies_add_and_edit_validate_company_icon_formats(): void
    {
        $addView = $this->withSession($this->adminSession())->get('/companies/add');
        $addView->assertStatus(200);
        $addView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $addView->assertSee('Allowed formats: JPG, PNG, GIF, BMP', false);
        $addView->assertSee('validateCompanyIconFile(true, true)', false);

        $editView = $this->withSession($this->adminSession())->get('/companies/edit?id=11');
        $editView->assertStatus(200);
        $editView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $editView->assertSee('validateCompanyIconFile(true, false)', false);

        $csvFile = UploadedFile::fake()->createWithContent('bad.csv', "a,b\n1,2\n");

        $saveCsv = $this->withSession($this->adminSession())
            ->from('/companies/add')
            ->post('/companies/save', [
                'name' => 'CSV Test Co',
                'valid_till' => now()->addYear()->toDateString(),
                'person_title' => 'Mr',
                'email' => 'csvco@example.com',
                'contact' => '9876543210',
                'logo' => $csvFile,
            ]);
        $saveCsv->assertRedirect('/companies/add');
        $saveCsv->assertSessionHasErrors('logo');
        $this->assertNull(DB::table('companies')->where('email', 'csvco@example.com')->first());

        $webpFile = UploadedFile::fake()->create('bad.webp', 10, 'image/webp');
        $updateWebp = $this->withSession($this->adminSession())
            ->from('/companies/edit?id=11')
            ->post('/companies/update', [
                'id' => 11,
                'name' => 'Icon Corp Updated',
                'logo' => $webpFile,
            ]);
        $updateWebp->assertRedirect('/companies/edit?id=11');
        $updateWebp->assertSessionHasErrors('logo');
        $this->assertNull(DB::table('companies')->where('id', 11)->value('logo'));

        $pngFile = UploadedFile::fake()->image('valid-icon.png', 120, 120);
        $updatePng = $this->withSession($this->adminSession())
            ->post('/companies/update', [
                'id' => 11,
                'name' => 'Icon Corp Updated',
                'logo' => $pngFile,
            ]);
        $updatePng->assertSessionHasNoErrors();

        $savedLogo = DB::table('companies')->where('id', 11)->value('logo');
        $this->assertNotEmpty($savedLogo);
        $this->assertStringEndsWith('.png', $savedLogo);

        @unlink(public_path('uploads/company/' . $savedLogo));
        @unlink(public_path('uploads/company/thumbnail/' . $savedLogo));
    }

    public function test_user_personal_validates_profile_image_formats(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('work_sectors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('state_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->timestamps();
        });
        Schema::create('user_locations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
        });
        Schema::create('user_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
        });
        Schema::create('user_assets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
        });
        Schema::create('user_technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
        });
        Schema::create('user_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type')->nullable();
            $table->integer('parent_id')->nullable();
        });
        Schema::create('user_role_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_access_id')->nullable();
            $table->integer('user_role_id')->nullable();
            $table->tinyInteger('is_list')->default(0);
        });
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('work_sector')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('email_personal')->nullable();
            $table->date('dob')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('whats_app')->nullable();
            $table->string('linkedin')->nullable();
            $table->integer('p_country')->nullable();
            $table->integer('p_state')->nullable();
            $table->integer('p_city')->nullable();
            $table->string('p_postal_address')->nullable();
            $table->string('p_zip')->nullable();
            $table->string('p_nearest_landmark')->nullable();
            $table->tinyInteger('same_as')->default(0);
            $table->integer('c_country')->nullable();
            $table->integer('c_state')->nullable();
            $table->integer('c_city')->nullable();
            $table->string('c_postal_address')->nullable();
            $table->string('c_zip')->nullable();
            $table->string('c_nearest_landmark')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('adhar_card')->nullable();
            $table->string('emp_id')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        DB::table('users')->insert([
            'id' => 21,
            'company_id' => 11,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $userSession = [
            'pmz_user_id' => 21,
            'pmz_user_type' => 'user',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 11,
        ];

        $getPersonal = $this->withSession($userSession)->get('/user/personal');
        $getPersonal->assertStatus(200);
        $getPersonal->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $getPersonal->assertSee('Allowed formats: JPG, PNG, GIF, BMP', false);
        $getPersonal->assertSee("validateAllowedImageFile('profile_image', 'profile_image_error'", false);

        $csvFile = UploadedFile::fake()->createWithContent('bad.csv', "a,b\n1,2\n");
        $csvRes = $this->withSession($userSession)
            ->from('/user/personal')
            ->post('/update-profile-personal', [
                'dob' => '1995-05-10',
                'email_personal' => 'jane.personal@example.com',
                'contact_no' => '9876543210',
                'p_postal_address' => '123 Main St',
                'profile_image' => $csvFile,
            ]);
        $csvRes->assertRedirect('/user/personal');
        $csvRes->assertSessionHasErrors('profile_image');
        $this->assertNull(DB::table('users')->where('id', 21)->value('profile_image'));

        $webpFile = UploadedFile::fake()->create('avatar.webp', 10, 'image/webp');
        $webpRes = $this->withSession($userSession)
            ->from('/user/personal')
            ->post('/update-profile-personal', [
                'dob' => '1995-05-10',
                'email_personal' => 'jane.personal@example.com',
                'contact_no' => '9876543210',
                'p_postal_address' => '123 Main St',
                'profile_image' => $webpFile,
            ]);
        $webpRes->assertRedirect('/user/personal');
        $webpRes->assertSessionHasErrors('profile_image');
        $this->assertNull(DB::table('users')->where('id', 21)->value('profile_image'));

        $pngFile = UploadedFile::fake()->image('avatar.png', 120, 120);
        $pngRes = $this->withSession($userSession)
            ->post('/update-profile-personal', [
                'dob' => '1995-05-10',
                'email_personal' => 'jane.personal@example.com',
                'contact_no' => '9876543210',
                'p_postal_address' => '123 Main St',
                'same_as' => 1,
                'profile_image' => $pngFile,
            ]);
        $pngRes->assertRedirect(route('user.verification'));
        $pngRes->assertSessionHasNoErrors();

        $savedImage = DB::table('users')->where('id', 21)->value('profile_image');
        $this->assertNotEmpty($savedImage);
        $this->assertStringEndsWith('.png', $savedImage);

        @unlink(public_path('uploads/user_images/' . $savedImage));
        @unlink(public_path('uploads/user_images/thumbnail/' . $savedImage));
    }

    public function test_client_add_and_edit_validate_profile_logo_formats(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('branch_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('username')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->string('qrcode_password')->nullable();
            $table->string('verification_code')->nullable();
            $table->string('qrcode_name')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        DB::table('clients')->insert([
            'id' => 31,
            'company_id' => 11,
            'title' => 'Mr',
            'first_name' => 'Acme',
            'last_name' => 'Client',
            'email' => 'client@example.com',
            'status' => 1,
            'created_at' => now(),
        ]);

        $session = $this->adminSession();
        $addView = $this->withSession($session)->get('/client/add');
        $addView->assertStatus(200);
        $addView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $addView->assertSee('Allowed formats: JPG, PNG, GIF, BMP', false);
        $addView->assertSee("validateAllowedImageFile('profile_image', 'profile_image_error', true, false, 'profile logo')", false);

        $editView = $this->withSession($session)->get('/client/edit?id=31');
        $editView->assertStatus(200);
        $editView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $editView->assertSee("validateAllowedImageFile('profile_image', 'profile_image_error', true, false, 'profile logo')", false);

        $csvFile = UploadedFile::fake()->createWithContent('bad.csv', "a,b\n1,2\n");
        $saveCsv = $this->withSession($session)
            ->from('/client/add')
            ->post('/client/save', [
                'title' => 'Mr',
                'first_name' => 'CSV',
                'last_name' => 'Client',
                'email' => 'csvclient@example.com',
                'profile_image' => $csvFile,
            ]);
        $saveCsv->assertRedirect('/client/add');
        $saveCsv->assertSessionHasErrors('profile_image');
        $this->assertNull(DB::table('clients')->where('email', 'csvclient@example.com')->first());

        $webpFile = UploadedFile::fake()->create('logo.webp', 10, 'image/webp');
        $updateWebp = $this->withSession($session)
            ->from('/client/edit?id=31')
            ->post('/client/update', [
                'id' => 31,
                'title' => 'Mr',
                'profile_image' => $webpFile,
            ]);
        $updateWebp->assertRedirect('/client/edit?id=31');
        $updateWebp->assertSessionHasErrors('profile_image');
        $this->assertNull(DB::table('clients')->where('id', 31)->value('profile_image'));

        $pngFile = UploadedFile::fake()->image('client-logo.png', 120, 120);
        $updatePng = $this->withSession($session)
            ->post('/client/update', [
                'id' => 31,
                'title' => 'Mr',
                'status' => 1,
                'profile_image' => $pngFile,
            ]);
        $updatePng->assertSessionHasNoErrors();

        $savedLogo = DB::table('clients')->where('id', 31)->value('profile_image');
        $this->assertNotEmpty($savedLogo);
        $this->assertStringEndsWith('.png', $savedLogo);

        @unlink(public_path('uploads/client/' . $savedLogo));
        @unlink(public_path('uploads/client/thumbnail/' . $savedLogo));
    }

    public function test_holiday_add_and_edit_validate_upload_file_formats(): void
    {
        Schema::create('financial_years', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('holiday_masters', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
        Schema::create('holidays', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->integer('holiday_master_id')->nullable();
            $table->text('description')->nullable();
            $table->string('holiday_image')->nullable();
            $table->date('t_start')->nullable();
            $table->date('t_end')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        DB::table('financial_years')->insert([
            'id' => 1,
            'company_id' => 1,
            'title' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'status' => 1,
            'created_at' => now(),
        ]);
        DB::table('holiday_masters')->insert([
            'id' => 1,
            'name' => 'Republic Day',
            'status' => 1,
            'created_at' => now(),
        ]);
        DB::table('holidays')->insert([
            'id' => 41,
            'company_id' => 1,
            'financial_year_id' => 1,
            'holiday_master_id' => 1,
            't_start' => '2026-01-26',
            't_end' => '2026-01-26',
            'status' => 1,
            'created_at' => now(),
        ]);

        $session = $this->adminSession();
        $addView = $this->withSession($session)->get('/holiday/add');
        $addView->assertStatus(200);
        $addView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $addView->assertSee('Allowed formats: JPG, PNG, GIF, BMP', false);
        $addView->assertSee("validateAllowedImageFile('holiday_image', 'holiday_image_error', true, false, 'holiday image')", false);

        $editView = $this->withSession($session)->get('/holiday/edit?id=41');
        $editView->assertStatus(200);
        $editView->assertSee('accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp"', false);
        $editView->assertSee("validateAllowedImageFile('holiday_image', 'holiday_image_error', true, false, 'holiday image')", false);

        $csvFile = UploadedFile::fake()->createWithContent('bad.csv', "a,b\n1,2\n");
        $saveCsv = $this->withSession($session)
            ->from('/holiday/add')
            ->post('/holiday/save', [
                'financial_year_id' => 1,
                'holiday_master_id' => 1,
                't_start' => '2026-08-15',
                't_end' => '2026-08-15',
                'holiday_image' => $csvFile,
            ]);
        $saveCsv->assertRedirect('/holiday/add');
        $saveCsv->assertSessionHasErrors('holiday_image');
        $this->assertEquals(1, DB::table('holidays')->count());

        $webpFile = UploadedFile::fake()->create('holiday.webp', 10, 'image/webp');
        $updateWebp = $this->withSession($session)
            ->from('/holiday/edit?id=41')
            ->post('/holiday/update', [
                'id' => 41,
                'financial_year_id' => 1,
                'holiday_master_id' => 1,
                't_start' => '2026-01-26',
                't_end' => '2026-01-26',
                'holiday_image' => $webpFile,
            ]);
        $updateWebp->assertRedirect('/holiday/edit?id=41');
        $updateWebp->assertSessionHasErrors('holiday_image');
        $this->assertNull(DB::table('holidays')->where('id', 41)->value('holiday_image'));

        $pngFile = UploadedFile::fake()->image('holiday.png', 120, 120);
        $savePng = $this->withSession($session)
            ->post('/holiday/save', [
                'financial_year_id' => 1,
                'holiday_master_id' => 1,
                't_start' => '2026-08-15',
                't_end' => '2026-08-15',
                'status' => 1,
                'holiday_image' => $pngFile,
            ]);
        $savePng->assertRedirect(route('holiday'));
        $savePng->assertSessionHasNoErrors();

        $savedHolidayImage = DB::table('holidays')->where('t_start', '2026-08-15')->value('holiday_image');
        $this->assertNotEmpty($savedHolidayImage);
        $this->assertStringEndsWith('.png', $savedHolidayImage);

        @unlink(public_path('uploads/holiday_image/' . $savedHolidayImage));
        @unlink(public_path('uploads/holiday_image/thumbnail/' . $savedHolidayImage));
    }
}
