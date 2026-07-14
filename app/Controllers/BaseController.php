<?php

namespace App\Controllers;

use CodeIgniter\Controller;


class BaseController extends Controller
{

    protected function getPageTitle()
    {
        return "Default Application";
    }

     protected function getPageName()
    {
        return "Default Application";
    }

}