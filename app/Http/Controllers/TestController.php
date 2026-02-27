<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function testFile(Request $request)
    {
        if(
            !str_starts_with($request->headers->get('Content-Type'), 'multipart/form-data; boundary=----WebKitFormBoundary')
            || !str_starts_with($request->server('CONTENT_TYPE'), 'multipart/form-data; boundary=----WebKitFormBoundary')
        ) {
            dump($request->headers->get('Content-Type'), $request->server('CONTENT_TYPE'));
        }

        $request->validate(['banner' => 'required|file']);

        return 'File uploaded';
    }
}
