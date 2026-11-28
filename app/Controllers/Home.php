<?php

namespace App\Controllers;

/**
 * Unused for homepage — `/` is handled by Landing::brand.
 * Kept only for compatibility.
 */
class Home extends BaseController
{
    public function index()
    {
        return redirect()->to('/');
    }
}
