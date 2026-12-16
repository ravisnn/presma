<?php

namespace App\Tests\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class IndexTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    /** @test */
    public function it_checks_if_admin_user_exists_in_database()
    {
        $userModel = new \App\Models\UsersModel();
        $adminUser = $userModel->where('username', 'Admin')->first();

        $this->assertNotNull($adminUser, 'User dengan username "Admin" harus ada di database.');
        $this->assertEquals('Admin', $adminUser['username']);
    }

    /** @test */
    public function prestasi_page_should_load_and_match_content()
    {
        $result = $this->get('/prestasi');
        $result->assertStatus(200);
        // Pastikan kata "prestasi" muncul di halaman
        $result->assertSee('prestasi');
    }

    /** @test */
    public function logout_should_destroy_session_and_redirect()
    {
        // Set session login untuk simulasi user yang sedang login
        session()->set(['logged_in' => true, 'user_id' => 1]);

        $result = $this->get('/logout');
        // Setelah logout, user diarahkan ke halaman index
        $result->assertRedirectTo('/index');
        // Pastikan session 'logged_in' sudah dihapus
        $this->assertFalse(session()->has('logged_in'));
    }

    /** @test */
    public function logged_in_user_can_open_index()
    {
        $this->withSession([
            'logged_in' => true,
            'role' => 'Admin',
        ]);

        $result = $this->get('/index');

        $result->assertStatus(200);
        $result->assertSee('Presma');
    }

    /** @test */
    public function legacy_index_index_url_is_removed()
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('/index/index');
    }

    /** @test */
    public function logged_in_user_cannot_open_login_page()
    {
        $this->withSession([
            'logged_in' => true,
            'role' => 'Mahasiswa',
        ]);

        $result = $this->get('/login');

        $result->assertRedirectTo('/dashboard_mahasiswa');
    }

    /** @test */
    public function logged_in_user_cannot_submit_login_action()
    {
        $this->withSession([
            'logged_in' => true,
            'role' => 'Admin',
        ]);

        $result = $this->post('/login_action', [
            'user' => 'Admin',
            'password' => 'anything',
        ]);

        $result->assertRedirectTo('/dashboard_admin');
    }
}
