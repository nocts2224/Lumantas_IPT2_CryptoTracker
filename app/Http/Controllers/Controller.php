<?php

namespace App\Http\Controllers;

/**
 * Laravel 11/12 ships a minimal abstract Controller.
 * The traits (AuthorizesRequests, ValidatesRequests) are no longer
 * auto-included — ValidatesRequests methods like $this->validate()
 * are still available via the Request::validate() approach we use.
 */
abstract class Controller
{
    //
}
