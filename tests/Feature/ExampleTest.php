<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_beranda_dapat_diakses(): void
    {
        $this->get('/')->assertStatus(200);
    }
}
