<?php

namespace App\Controllers;

/**
 * Home is handled by Landing::brand (see Routes.php).
 * Kept for compatibility if anything still references Home::index.
 */
class Home extends BaseController
{
    public function index()
    {
        return redirect()->to('/');
    }
}
