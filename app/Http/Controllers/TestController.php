<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function testFile(Request $request)
    {
        dd($request->headers->get('Content-Type'), $request->server('CONTENT_TYPE'));
        abort_if(
            str_starts_with($request->headers->get('Content-Type'), 'multipart/form-data; --boundary')
            && str_starts_with($request->server('CONTENT_TYPE'), 'multipart/form-data; --boundary'),
            500
        );

        return 'File uploaded';
    }
}
