<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AMFCController extends Controller
{
   public function about() {
    $a = 10;
    $b = 20;
    $sum = $a + $b;
    return 'The sum of '.$a.' and '.$b.' is: '.$sum;
    }
}
