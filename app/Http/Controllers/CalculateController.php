<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculateController extends Controller
{
    public function addition() {
        $a = 10;
        $b = 20;
        $sum = $a + $b;
        return 'The sum of '.$a.' and '.$b.' is: '.$sum;
    }

    public function subtract() {
        $a = 10;
        $b = 20;
        $difference = $a - $b;
        return 'The difference of '.$a.' and '.$b.' is: '.$difference;
    }
    public function multiply() {
        $a = 10;
        $b = 20;
        $product = $a * $b;
        return 'The product of '.$a.' and '.$b.' is: '.$product;
    }
    public function divide() {
        $a = 10;
        $b = 20;
        if ($b != 0) {
            $quotient = $a / $b;
            return 'The quotient of '.$a.' and '.$b.' is: '.$quotient;
        } else {
            return 'Division by zero is not allowed.';
        }
    }
    public function remainder() {
        $a = 10;
        $b = 20;
        if ($b != 0) {
            $modulus = $a % $b;
            return 'The remainder of '.$a.' and '.$b.' is: '.$modulus;
        } else {
            return 'Modulus by zero is not allowed.';
        }
    }
}
