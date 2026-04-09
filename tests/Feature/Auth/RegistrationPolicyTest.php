<?php

test('registration page is not available when registration is disabled', function () {
    config()->set('auth.allow_registration', false);

    $response = $this->get('/register');

    $response->assertNotFound();
});
