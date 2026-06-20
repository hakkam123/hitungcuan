<?php

namespace Tests\Feature;

use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    public function test_company_profile_contains_public_navigation_and_core_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Berhenti tebak-tebakan harga.')
            ->assertSee('href="#fitur"', false)
            ->assertSee('href="#cara-kerja"', false)
            ->assertSee('href="#simulasi"', false)
            ->assertSee('href="#harga"', false)
            ->assertSee('href="#tentang"', false)
            ->assertSee('data-profit-simulator', false);
    }
}
