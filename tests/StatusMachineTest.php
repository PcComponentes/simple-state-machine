<?php
declare(strict_types=1);

namespace PcComponentes\SimpleStateMachine\Tests;

use PcComponentes\Ddd\Domain\Model\ValueObject\StringValueObject;
use PcComponentes\SimpleStateMachine\StatusMachine;
use PHPUnit\Framework\TestCase;

final class StatusMachineTest extends TestCase
{
    public function testAllowsConfiguredTransitionsAndRejectsOtherOnes(): void
    {
        $machine = new class {
            use StatusMachine;

            public function __construct()
            {
                $this->status = StringValueObject::from('new');
            }

            public function status(): StringValueObject
            {
                return $this->status;
            }

            public function change(string $status): void
            {
                $this->changeStatus(StringValueObject::from('1'), StringValueObject::from($status));
            }

            protected static function allowedStatusChanges(): array
            {
                return ['new' => ['used']];
            }

            protected static function notAllowedStatusChangeExceptionClass(): string
            {
                return TransitionRejected::class;
            }
        };

        $machine->change('used');
        self::assertSame('used', $machine->status()->value());

        $this->expectException(TransitionRejected::class);
        $machine->change('new');
    }
}
