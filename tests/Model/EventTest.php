<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Event;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class EventTest extends TestCase
{
    #[Test]
    public function toString_formatsNameAndDate(): void
    {
        $event = new Event();
        $event->name = 'Test Event';
        $event->date = '2026-01-01';

        $this->assertSame('Test Event (2026-01-01)', (string)$event);
    }
}
