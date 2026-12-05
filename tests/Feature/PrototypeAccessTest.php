<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrototypeAccessTest extends TestCase
{
    public function test_public_pages_render(): void
    {
        foreach (['/', '/about', '/contact', '/login', '/register', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_protected_routes_deny_guests_and_prototype_roles(): void
    {
        foreach (['/student/dashboard', '/admin/dashboard'] as $url) {
            $this->get($url)->assertForbidden();
            $this->withSession(['prototype_role' => 'admin'])->get($url)->assertForbidden();
            $this->withSession(['prototype_role' => 'student'])->get($url)->assertForbidden();
        }
    }

    public function test_unapproved_catalog_access_is_denied(): void
    {
        $this->get('/courses')->assertForbidden();
        $this->get('/courses/1')->assertForbidden();
    }
}
