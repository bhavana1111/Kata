<?php

use PHPUnit\Framework\TestCase;

class PrimeFactorsTest extends TestCase
{
    public function testPrimeFactors()
    {
        $factors = new \App\PrimeFactors();

        $this->assertEquals([], $factors->generate(1));
    }
     public function testPrimeFactorsFor2(){
        $factors = new \App\PrimeFactors();
        $this->assertEquals([2], $factors->generate(2));

     }

}