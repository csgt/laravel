<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_entry_point(): void
    {
        if (Route::has('login')) {
            $this->get('/')->assertRedirectToRoute('login');
            $this->withoutVite()->get(route('login'))->assertOk();

            return;
        }

        $this->get('/')->assertOk();
    }
}
