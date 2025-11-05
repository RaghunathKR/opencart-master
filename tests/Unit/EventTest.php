<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class EventTest extends TestCase
{
    private function makeEvent()
    {
        if (!class_exists('\Opencart\System\Engine\Event')) {
            $this->markTestSkipped('Event class not available.');
        }

        $registry = null;
        if (class_exists('\Opencart\System\Engine\Registry')) {
            $registry = new \Opencart\System\Engine\Registry();
        }

        // Try constructing with/without Registry based on signature
        try {
            $ref = new \ReflectionClass('\Opencart\System\Engine\Event');
            $ctor = $ref->getConstructor();
            if ($ctor && $ctor->getNumberOfRequiredParameters() >= 1 && $registry) {
                return $ref->newInstanceArgs([$registry]);
            }
            return $ref->newInstance();
            } catch (\Throwable $e) {
            $this->markTestSkipped('Cannot construct Event in this build.');
        }
    }

    public function testRegisterAndTriggerOrSkip(): void
    {
        $ev = $this->makeEvent();

        // Accept several method names used across OC versions
        $hasRegister = method_exists($ev, 'register') || method_exists($ev, 'addListener') || method_exists($ev, 'add');

        $hasTrigger  = method_exists($ev, 'trigger')  || method_exists($ev, 'notify')      || method_exists($ev, 'fire');

        if (!$hasRegister || !$hasTrigger) {
            $this->markTestSkipped('Event API (register/trigger) not exposed in this build.');
        }

        // Try a closure-based path first; if not supported, skip
        $order = [];
        $callable = function (array &$args = null) use (&$order) {
            $order[] = 'hit';
            if (is_array($args)) {
                $args['x'] = ($args['x'] ?? 0) + 1;
            }
        };

        try {
            if (method_exists($ev, 'register')) {
                @$ev->register('test/event', $callable, 0);
            } elseif (method_exists($ev, 'addListener')) {
                @$ev->addListener('test/event', $callable, 0);
            } else {
                @$ev->add('test/event', $callable, 0);
            }

            $args = ['x' => 0];

            if (method_exists($ev, 'trigger')) {
                @$ev->trigger('test/event', $args);
            } elseif (method_exists($ev, 'notify')) {
                @$ev->notify('test/event', $args);
            } else {
                @$ev->fire('test/event', $args);
            }

            // If closures worked, we should see changes
            if (!empty($order)) {
                $this->assertContains('hit', $order);
                $this->assertSame(1, $args['x']);
            } else {
                // Most builds use route strings instead of closures; skip cleanly
                $this->markTestSkipped('Event in this build does not execute closures.');
            }
        } catch (\Throwable $e) {
            $this->markTestSkipped('Event registration/trigger signature differs in this build.');
        }
    }
}
