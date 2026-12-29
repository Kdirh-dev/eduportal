<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnrollmentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_des_inscriptions_s_affiche_pour_un_administrateur(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@educonnect.tg')->firstOrFail();

        $this->actingAs($admin)->get('/admin/enrollments')->assertOk();
    }
}
