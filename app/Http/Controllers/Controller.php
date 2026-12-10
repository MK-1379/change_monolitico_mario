<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // Da a todos los controladores el método $this->authorize(), que usa las Policies
    use AuthorizesRequests;
}
