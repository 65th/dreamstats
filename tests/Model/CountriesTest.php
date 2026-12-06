<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Countries;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CountriesTest extends TestCase
{
    #[Test]
    public function all_containsKnownCountryMappings(): void
    {
        $countries = Countries::all();

        $this->assertSame('Russia', $countries['ru']);
        $this->assertSame('USA', $countries['us']);
        $this->assertCount(38, $countries);
    }
}
