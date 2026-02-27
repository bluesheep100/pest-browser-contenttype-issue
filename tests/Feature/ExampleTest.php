<?php

it('returns a successful response', function () {
    visit(route('welcome'))
//    visit('http://127.0.0.1:8000')
        ->screenshot(true, 'visit')
        ->attach('input[name="banner"]', base_path('tests/Fixtures/vertical.jpg'))
        ->screenshot(true, 'attached')
        ->click('Submit')
        ->screenshot(true, 'post-submit')
        ->assertSee('File uploaded');
});
