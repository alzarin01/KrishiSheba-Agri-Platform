<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_empty_database_gets_demo_data_once_and_the_admin_password_from_the_server()
    {
        // Empty every table inside the test's transaction
        $tables = array_diff(Schema::getTableListing(schemaQualified: false), ['migrations']);
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('TRUNCATE ' . implode(', ', $tables) . ' CASCADE');
        } else {
            DB::statement('PRAGMA defer_foreign_keys = ON');
            foreach ($tables as $table) DB::table($table)->delete();
        }
        $this->assertSame(0, User::count());
        config(['app.admin_password' => 'from-the-server']);
        $this->artisan('demo:prepare')->assertSuccessful();
        $crops = Product::count();
        $this->artisan('demo:prepare')->assertSuccessful();

        $this->assertGreaterThan(15, $crops);
        $this->assertSame($crops, Product::count());
        $this->assertTrue(Hash::check('from-the-server', User::where('role', 'admin')->first()->password));
    }

    public function test_a_public_server_never_keeps_the_admin_password_from_the_code()
    {
        config(['app.admin_password' => null]);
        $this->app->detectEnvironment(fn () => 'production');
        $this->artisan('demo:prepare')->assertSuccessful();

        $this->assertFalse(Hash::check('password123', User::where('role', 'admin')->first()->password));
    }

    public function test_search_ignores_upper_and_lower_case()
    {
        $this->artisan('demo:prepare');
        $this->get('/marketplace?search=TOMATOES')->assertOk()->assertSee('গোদাগাড়ীর পাকা টমেটো');
        // PostgreSQL compares case with "like", so the query has to use "ilike" there
        $sql = Product::on('pgsql')->whereLike('name_en', '%x%')->toSql();
        $this->assertStringContainsString('ilike', $sql);
    }

    public function test_no_php_file_prints_anything_before_its_opening_tag()
    {
        // One blank line there stops every cookie and redirect on a server without output buffering
        foreach (['app', 'bootstrap', 'config', 'routes'] as $folder) {
            foreach (\Illuminate\Support\Facades\File::allFiles(base_path($folder)) as $file) {
                if ($file->getExtension() === 'php') {
                    $this->assertStringStartsWith('<?php', $file->getContents(), $file->getRelativePathname());
                }
            }
        }
    }

    public function test_uploads_survive_a_restart_that_empties_the_disk()
    {
        $root = storage_path('framework/testing/kept');
        \Illuminate\Support\Facades\File::deleteDirectory($root);
        config(['filesystems.disks.public' => ['driver' => 'kept', 'root' => $root, 'visibility' => 'public', 'url' => '/storage']]);
        $disk = \Illuminate\Support\Facades\Storage::forgetDisk('public')->disk('public');

        $path = \Illuminate\Http\UploadedFile::fake()->image('crop.jpg', 60, 40)->store('crops', 'public');
        $photo = $disk->get($path);
        \Illuminate\Support\Facades\File::deleteDirectory($root);
        $this->artisan('uploads:restore')->assertSuccessful();
        $this->assertSame($photo, file_get_contents("{$root}/{$path}"));

        $disk->delete($path);
        $this->assertDatabaseCount('kept_uploads', 0);
        \Illuminate\Support\Facades\File::deleteDirectory($root);
    }
}
