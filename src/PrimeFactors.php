<?php

namespace App;

class PrimeFactors
{
    public function generate($number)
    {
        $factors =[];
//        if($number >1)
//        {
//            return [$factors];
//        }
        if($number%2===0)
        {
            $factors[]=2;

            $number = $number/2;
        }
        return [];
    }
}
