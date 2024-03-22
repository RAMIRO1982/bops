<?php


test('no one can see the supplier requests if is not logged', function () {
    $this->get('/supplier-requests')
        ->assertRedirect('/login');
});
