<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class KrishiShebaTest extends TestCase
{
    public function test_homepage_loads_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('KrishiSheba');
    }

    public function test_marketplace_loads_successfully()
    {
        $response = $this->get('/marketplace');
        $response->assertStatus(200);
    }

    public function test_supplies_loads_successfully()
    {
        $response = $this->get('/supplies');
        $response->assertStatus(200);
    }

    public function test_articles_loads_successfully()
    {
        $response = $this->get('/articles');
        $response->assertStatus(200);
    }

    public function test_weather_loads_successfully()
    {
        $response = $this->get('/weather');
        $response->assertStatus(200);
    }

    public function test_market_prices_loads_successfully()
    {
        $response = $this->get('/market-prices');
        $response->assertStatus(200);
    }

    public function test_ai_scanner_loads_successfully()
    {
        $response = $this->get('/ai-scanner');
        $response->assertStatus(200);
    }

    public function test_cart_loads_successfully()
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
    }

    public function test_farmer_dashboard_accessible_by_farmer()
    {
        $farmer = User::where('role', 'farmer')->first();
        $response = $this->actingAs($farmer)->get('/farmer/dashboard');
        $response->assertStatus(200);
    }

    public function test_buyer_dashboard_accessible_by_buyer()
    {
        $buyer = User::where('role', 'buyer')->first();
        $response = $this->actingAs($buyer)->get('/buyer/dashboard');
        $response->assertStatus(200);
    }

    public function test_expert_dashboard_accessible_by_expert()
    {
        $expert = User::where('role', 'expert')->first();
        $response = $this->actingAs($expert)->get('/expert/dashboard');
        $response->assertStatus(200);
    }

    public function test_admin_dashboard_accessible_by_admin()
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_registration_page_loads_successfully()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_forgot_password_page_loads_successfully()
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(200);
    }
}
