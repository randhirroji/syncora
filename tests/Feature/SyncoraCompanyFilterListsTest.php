<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraCompanyFilterListsTest extends TestCase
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
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('holiday_masters', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_banks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_holding_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_account_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->string('user_type')->nullable();
            $table->timestamps();
        });
    }

    private function adminSession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 1,
        ];
    }

    public function test_master_holiday_and_bank_have_company_filter_before_download_csv_and_filter_properly(): void
    {
        DB::table('countries')->insert(['id' => 1, 'name' => 'India', 'status' => 1, 'created_at' => now()]);
        DB::table('companies')->insert([
            ['id' => 2, 'name' => 'Next Solutions', 'status' => 1, 'created_at' => now()],
            ['id' => 5, 'name' => 'Acme Corp', 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('holiday_masters')->insert([
            ['id' => 1, 'company_id' => null, 'country_id' => 1, 'name' => 'Republic Day', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 2, 'country_id' => 1, 'name' => 'Founder Day', 'status' => 1, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'country_id' => 1, 'name' => 'Acme Holiday', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('company_banks')->insert([
            ['id' => 1, 'company_id' => null, 'country_id' => 1, 'name' => 'SBI Global', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 2, 'country_id' => 1, 'name' => 'HDFC Next', 'status' => 1, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'country_id' => 1, 'name' => 'ICICI Acme', 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        // Master Holiday (defaults to Global selected when no company_id query param is passed)
        $mhDefault = $this->withSession($session)->get(route('master_holiday'));
        $mhDefault->assertStatus(200);
        $mhHtml = $mhDefault->getContent();
        $mhFormPos = strpos($mhHtml, 'masterHolidayFilterForm');
        $mhCsvPos = strpos($mhHtml, 'Download Sample CSV');
        $this->assertNotFalse($mhFormPos);
        $this->assertNotFalse($mhCsvPos);
        $this->assertLessThan($mhCsvPos, $mhFormPos);
        $mhDefault->assertSee('<span class="filter-text">Syncora Admin</span>', false);
        $mhDefault->assertSee('<td>Syncora Admin</td>', false);
        $mhDefault->assertSee('<td>Republic Day</td>', false);
        $mhDefault->assertDontSee('<td>Founder Day</td>', false);

        $mhAll = $this->withSession($session)->get(route('master_holiday', ['company_id' => '']));
        $mhAll->assertStatus(200);
        $mhAll->assertSee('<td>Republic Day</td>', false);
        $mhAll->assertSee('<td>Founder Day</td>', false);
        $mhAll->assertSee('Next Solutions');

        $mhCompany = $this->withSession($session)->get(route('master_holiday', ['company_id' => 2]));
        $mhCompany->assertStatus(200);
        $mhCompany->assertSee('<td>Founder Day</td>', false);
        $mhCompany->assertDontSee('<td>Republic Day</td>', false);
        $mhCompany->assertDontSee('<td>Acme Holiday</td>', false);

        // Bank (defaults to Global selected when no company_id query param is passed)
        $bankDefault = $this->withSession($session)->get(route('bank'));
        $bankDefault->assertStatus(200);
        $bankHtml = $bankDefault->getContent();
        $bankFormPos = strpos($bankHtml, 'bankFilterForm');
        $bankCsvPos = strpos($bankHtml, 'Download Sample CSV');
        $this->assertNotFalse($bankFormPos);
        $this->assertNotFalse($bankCsvPos);
        $this->assertLessThan($bankCsvPos, $bankFormPos);
        $bankDefault->assertSee('<span class="filter-text">Syncora Admin</span>', false);
        $bankDefault->assertSee('<td>Syncora Admin</td>', false);
        $bankDefault->assertSee('<td>SBI Global</td>', false);
        $bankDefault->assertDontSee('<td>HDFC Next</td>', false);

        $bankAll = $this->withSession($session)->get(route('bank', ['company_id' => '']));
        $bankAll->assertStatus(200);
        $bankAll->assertSee('<td>SBI Global</td>', false);
        $bankAll->assertSee('<td>HDFC Next</td>', false);
        $bankAll->assertSee('Next Solutions');

        $bankCompany = $this->withSession($session)->get(route('bank', ['company_id' => 2]));
        $bankCompany->assertStatus(200);
        $bankCompany->assertSee('<td>HDFC Next</td>', false);
        $bankCompany->assertDontSee('<td>SBI Global</td>', false);
        $bankCompany->assertDontSee('<td>ICICI Acme</td>', false);
    }

    public function test_holding_type_and_account_type_default_to_global_and_filter_by_company(): void
    {
        DB::table('countries')->insert(['id' => 1, 'name' => 'India', 'status' => 1, 'created_at' => now()]);
        DB::table('companies')->insert([
            ['id' => 2, 'name' => 'Next Solutions', 'status' => 1, 'created_at' => now()],
            ['id' => 5, 'name' => 'Acme Corp', 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('company_holding_types')->insert([
            ['id' => 1, 'company_id' => null, 'country_id' => 1, 'name' => 'Individual Global', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 2, 'country_id' => 1, 'name' => 'Corporate Next', 'status' => 1, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'country_id' => 1, 'name' => 'Trust Acme', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('company_account_types')->insert([
            ['id' => 1, 'company_id' => null, 'country_id' => 1, 'name' => 'Savings Global', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 2, 'country_id' => 1, 'name' => 'Escrow Next', 'status' => 1, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'country_id' => 1, 'name' => 'Salary Acme', 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        // Holding Type
        $htDefault = $this->withSession($session)->get(route('holding_type'));
        $htDefault->assertStatus(200);
        $htHtml = $htDefault->getContent();
        $this->assertLessThan(strpos($htHtml, 'Download Sample CSV'), strpos($htHtml, 'holdingTypeFilterForm'));
        $htDefault->assertSee('<span class="filter-text">Syncora Admin</span>', false);
        $htDefault->assertSee('<td>Syncora Admin</td>', false);
        $htDefault->assertSee('<td>Individual Global</td>', false);
        $htDefault->assertDontSee('<td>Corporate Next</td>', false);

        $htAll = $this->withSession($session)->get(route('holding_type', ['company_id' => '']));
        $htAll->assertStatus(200);
        $htAll->assertSee('<td>Individual Global</td>', false);
        $htAll->assertSee('<td>Corporate Next</td>', false);

        $htCompany = $this->withSession($session)->get(route('holding_type', ['company_id' => 2]));
        $htCompany->assertStatus(200);
        $htCompany->assertSee('<td>Corporate Next</td>', false);
        $htCompany->assertDontSee('<td>Individual Global</td>', false);

        // Account Type
        $atDefault = $this->withSession($session)->get(route('account_type'));
        $atDefault->assertStatus(200);
        $atHtml = $atDefault->getContent();
        $this->assertLessThan(strpos($atHtml, 'Download Sample CSV'), strpos($atHtml, 'accountTypeFilterForm'));
        $atDefault->assertSee('<span class="filter-text">Syncora Admin</span>', false);
        $atDefault->assertSee('<td>Syncora Admin</td>', false);
        $atDefault->assertSee('<td>Savings Global</td>', false);
        $atDefault->assertDontSee('<td>Escrow Next</td>', false);

        $atAll = $this->withSession($session)->get(route('account_type', ['company_id' => '']));
        $atAll->assertStatus(200);
        $atAll->assertSee('<td>Savings Global</td>', false);
        $atAll->assertSee('<td>Escrow Next</td>', false);

        $atCompany = $this->withSession($session)->get(route('account_type', ['company_id' => 2]));
        $atCompany->assertStatus(200);
        $atCompany->assertSee('<td>Escrow Next</td>', false);
        $atCompany->assertDontSee('<td>Savings Global</td>', false);
    }
}
