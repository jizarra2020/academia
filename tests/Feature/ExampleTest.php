<?php

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200);
});

test('dark body dot grid background styles are defined', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toContain('body.bg-dark-bg')
        ->toContain('--dot-grid-size')
        ->toContain('radial-gradient(circle at top')
        ->toContain('background-attachment: fixed');
});
