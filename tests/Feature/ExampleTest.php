<?php

it('returns a successful response', function () {
    $page = visit('http://localhost:8000/')
//    $page = visit(route('welcome'))
        ->attach('input[name="banner"]', base_path('tests/Fixtures/vertical.jpg'));
    dump('Attached');
    $page = $page->click('Submit');

    dump('Submitted');
    $page
        ->screenshot()
        ->assertSee('File uploaded');


});
