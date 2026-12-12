<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32)), 'database.default' => 'sqlite', 'database.connections.sqlite.url' => null, 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->artisan('migrate')->assertSuccessful();
        $this->withoutVite()->get('/')->assertOk()->assertSee('Пока нет предстоящих мероприятий.')->assertSee('Новостей пока нет.');
    }
}
