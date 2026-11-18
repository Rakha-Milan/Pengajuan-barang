<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_page_opens_the_public_request_form_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Form Pengajuan Barang')
            ->assertSee('href="' . route('login') . '"', false);
        $this->get('/login')
            ->assertOk()
            ->assertSee('Kembali ke Form Pengajuan')
            ->assertSee('href="' . route('dashboard') . '"', false);
    }

    public function test_guest_can_open_pengajuan_form_without_admin_controls(): void
    {
        $this->get(route('pengajuan.create'))
            ->assertOk()
            ->assertSee('Login tidak diperlukan')
            ->assertDontSee('name="status"');

        $this->get(route('pengajuan.index'))->assertRedirect(route('login'));
    }
}
