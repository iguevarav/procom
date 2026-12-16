<?php

it('redirects the entry point to login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
