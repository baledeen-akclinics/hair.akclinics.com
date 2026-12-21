<?php

namespace App\Controllers;

class Typeform extends BaseController
{
    /**
     * Typeform-style hair transplant assessment.
     * URL: /typeform/hair-transplant
     */
    public function hairTransplant(): string
    {
        return view('typeform/hair-transplant');
    }
}
