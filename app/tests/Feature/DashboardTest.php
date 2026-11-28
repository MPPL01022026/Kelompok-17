<?php

test('guests are redirected to the admin login page', function () {
    $response = $this->get('/admin');
    $response->assertRedirect('/admin/login');
});

test('authenticated admins can visit the admin dashboard', function () {
    $response = $this->withSession(['admin' => 'admin'])->get('/admin');
    $response->assertStatus(200);
});
