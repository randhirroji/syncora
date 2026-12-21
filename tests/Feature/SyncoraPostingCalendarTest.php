<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraPostingCalendarTest extends TestCase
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

        Schema::create('posting_calendar_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('social_media_platforms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('posting_calendars', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->integer('client_id')->nullable();
            $table->integer('posting_calendar_type_id')->nullable();
            $table->date('post_date')->nullable();
            $table->string('post_day', 100)->nullable();
            $table->string('content_category')->nullable();
            $table->string('topic')->nullable();
            $table->text('post')->nullable();
            $table->string('creative_asset')->nullable();
            $table->string('graphic_links')->nullable();
            $table->tinyInteger('graphic_approved')->nullable();
            $table->string('cta')->nullable();
            $table->text('hashtags')->nullable();
            $table->string('posting_time', 50)->nullable();
            $table->text('notes')->nullable();
            $table->tinyInteger('posting_status')->nullable();
            $table->integer('contract_for')->nullable();
            $table->integer('remaining')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('posting_calendar_social_media', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('posting_calendar_id');
            $table->integer('social_media_platform_id');
            $table->string('link')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('posting_calendar_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('posting_calendar_id');
            $table->integer('user_id');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        DB::table('posting_calendar_types')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Carousel',
            'status' => 1,
        ]);

        DB::table('social_media_platforms')->insert([
            ['id' => 1, 'company_id' => null, 'name' => 'Instagram', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'name' => 'LinkedIn', 'status' => 1],
        ]);

        DB::table('users')->insert([
            'id' => 10,
            'company_id' => 5,
            'title' => 'Mr.',
            'first_name' => 'Alex',
            'last_name' => 'Editor',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);

        DB::table('clients')->insert([
            'id' => 20,
            'company_id' => 5,
            'title' => 'Other',
            'first_name' => 'Acme',
            'last_name' => 'Corp',
            'status' => 1,
        ]);
    }

    private function companySession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_add_save_edit_and_update_use_all_matching_fields()
    {
        $session = $this->companySession();

        $addRes = $this->withSession($session)->get(route('posting_calendars.add'));
        $addRes->assertStatus(200);
        $addRes->assertSee('name="post_day"', false);
        $addRes->assertSee('name="content_category"', false);
        $addRes->assertSee('name="topic"', false);
        $addRes->assertSee('name="creative_asset"', false);
        $addRes->assertSee('name="cta"', false);
        $addRes->assertSee('name="hashtags"', false);
        $addRes->assertSee('name="posting_time"', false);
        $addRes->assertSee('time-input-wrapper', false);
        $addRes->assertSee("openTimePicker('posting_time')", false);
        $addRes->assertSee('time-picker-input', false);
        $addRes->assertSee('showPicker', false);
        $addRes->assertSee('name="notes"', false);
        foreach ([
            'post_date',
            'post_day',
            'posting_calendar_type_id',
            'content_category',
            'topic',
            'creative_asset',
            'graphic_links',
            'cta',
            'hashtags',
            'posting_time',
            'notes',
            'social_media_platform',
        ] as $validatedField) {
            $addRes->assertSee($validatedField, false);
        }
        $addRes->assertSee('setFieldValidationError', false);
        $addRes->assertSee('status-radio-group" style="flex-wrap: wrap;"', false);

        $saveRes = $this->withSession($session)->post(route('posting_calendars.save'), [
            'post_date' => '2026-12-10',
            'post_day' => 'Thursday',
            'posting_calendar_type_id' => 1,
            'content_category' => 'Product Education',
            'topic' => 'Feature Launch Overview',
            'post' => '<p>Main caption text</p>',
            'creative_asset' => 'Launch Banner',
            'graphic_links' => 'https://assets.example.com/banner',
            'cta' => 'Learn More',
            'hashtags' => '#launch #product',
            'posting_time' => '14:30',
            'users' => [10],
            'client_id' => 20,
            'social_media_links' => [1 => 'https://instagram.com/p/123'],
            'notes' => 'Coordinate with design team',
            'posting_status' => 7,
            'status' => 1,
        ]);
        $saveRes->assertRedirect(route('posting_calendars'));

        $record = DB::table('posting_calendars')->first();
        $this->assertNotNull($record);
        $this->assertSame('2026-12-10', $record->post_date);
        $this->assertSame('Thursday', $record->post_day);
        $this->assertSame('Product Education', $record->content_category);
        $this->assertSame('Feature Launch Overview', $record->topic);
        $this->assertSame('<p>Main caption text</p>', $record->post);
        $this->assertSame('Launch Banner', $record->creative_asset);
        $this->assertSame('https://assets.example.com/banner', $record->graphic_links);
        $this->assertSame('Learn More', $record->cta);
        $this->assertSame('#launch #product', $record->hashtags);
        $this->assertSame('14:30', $record->posting_time);
        $this->assertSame('Coordinate with design team', $record->notes);
        $this->assertEquals(7, $record->posting_status);

        $editRes = $this->withSession($session)->get(route('posting_calendars.edit', ['id' => $record->id]));
        $editRes->assertStatus(200);
        $editRes->assertSee('value="2026-12-10"', false);
        $editRes->assertSee('value="Thursday"', false);
        $editRes->assertSee('value="Product Education"', false);
        $editRes->assertSee('value="Feature Launch Overview"', false);
        $editRes->assertSee('value="Launch Banner"', false);
        $editRes->assertSee('value="https://assets.example.com/banner"', false);
        $editRes->assertSee('value="Learn More"', false);
        $editRes->assertSee('value="#launch #product"', false);
        $editRes->assertSee('value="14:30"', false);
        $editRes->assertSee('time-input-wrapper', false);
        $editRes->assertSee("openTimePicker('posting_time')", false);
        $editRes->assertSee('time-picker-input', false);
        $editRes->assertSee('showPicker', false);
        $editRes->assertSee('Coordinate with design team');
        $editRes->assertSee('Instagram');
        $editRes->assertSee('LinkedIn');
        $editRes->assertSee('Scheduled');
        $editRes->assertSee('Published');
        $editRes->assertDontSee('Graphic Approved');
        $editRes->assertSee('setFieldValidationError', false);
        $editRes->assertSee('status-radio-group" style="flex-wrap: wrap;"', false);
        $this->assertStringContainsString('flex-wrap: wrap;', file_get_contents(public_path('admin/css/style-new.css')));

        $updateRes = $this->withSession($session)->post(route('posting_calendars.update'), [
            'id' => $record->id,
            'post_date' => '2026-12-15',
            'post_day' => 'Tuesday',
            'posting_calendar_type_id' => 1,
            'content_category' => 'Case Study',
            'topic' => 'Updated Topic',
            'post' => '<p>Updated caption</p>',
            'creative_asset' => 'Updated Creative',
            'graphic_links' => 'https://assets.example.com/v2',
            'cta' => 'Book Demo',
            'hashtags' => '#casestudy',
            'posting_time' => '16:00',
            'users' => [10],
            'client_id' => 20,
            'social_media_links' => [2 => 'https://linkedin.com/feed/update/456'],
            'notes' => 'Updated review notes',
            'posting_status' => 8,
            'status' => 1,
        ]);
        $updateRes->assertRedirect(route('posting_calendars'));

        $updated = DB::table('posting_calendars')->where('id', $record->id)->first();
        $this->assertSame('2026-12-15', $updated->post_date);
        $this->assertSame('Tuesday', $updated->post_day);
        $this->assertSame('Case Study', $updated->content_category);
        $this->assertSame('Updated Topic', $updated->topic);
        $this->assertSame('<p>Updated caption</p>', $updated->post);
        $this->assertSame('Updated Creative', $updated->creative_asset);
        $this->assertSame('https://assets.example.com/v2', $updated->graphic_links);
        $this->assertSame('Book Demo', $updated->cta);
        $this->assertSame('#casestudy', $updated->hashtags);
        $this->assertSame('16:00', $updated->posting_time);
        $this->assertSame('Updated review notes', $updated->notes);
        $this->assertEquals(8, $updated->posting_status);
    }
}
