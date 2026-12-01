<?php

test('the login page is available to guests', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Masuk ke akunmu');
});
