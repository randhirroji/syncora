<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraProjectSaveTest extends TestCase
{
    private ?string $createdQrFile = null;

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

        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->string('project_name')->nullable();
            $table->string('project_type')->nullable();
            $table->string('project_icon')->nullable();
            $table->string('project_timezone')->nullable();
            $table->string('project_client_name')->nullable();
            $table->string('project_launch_countries')->nullable();
            $table->string('project_target_audience')->nullable();
            $table->date('start_date')->nullable();
            $table->string('total_hours')->nullable();
            $table->string('qrcode_name')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_completed_init')->default(0);
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        if ($this->createdQrFile && file_exists($this->createdQrFile)) {
            @unlink($this->createdQrFile);
        }
        parent::tearDown();
    }

    public function test_project_save_generates_svg_qrcode_without_calling_move_on_html_string()
    {
        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $response = $this->withSession($session)->post(route('project.save'), [
            'project_type' => 'Project',
            'project_name' => 'QR Test Project',
            'start_date' => '2026-12-08',
            'total_hours' => '100',
            'description' => 'Testing project save QR generation',
            'status' => 1,
        ]);

        $response->assertRedirect(route('project'));

        $project = DB::table('projects')->first();
        $this->assertNotNull($project);
        $this->assertNotEmpty($project->qrcode_name);
        $this->assertStringEndsWith('.svg', $project->qrcode_name);

        $qrPath = public_path('uploads/project_qrcode' . DIRECTORY_SEPARATOR . $project->qrcode_name);
        $this->createdQrFile = $qrPath;
        $this->assertFileExists($qrPath);
        $this->assertStringContainsString('<svg', file_get_contents($qrPath));
    }
}
