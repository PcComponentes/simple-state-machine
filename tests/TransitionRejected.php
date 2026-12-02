<?php
declare(strict_types=1);

namespace PcComponentes\SimpleStateMachine\Tests;

use PcComponentes\Ddd\Domain\Model\ValueObject\StringValueObject;
use PcComponentes\SimpleStateMachine\StatusChangeNotAllowedException;

final class TransitionRejected extends \DomainException implements StatusChangeNotAllowedException
{
    public static function from(StringValueObject $id, StringValueObject $currentStatus, StringValueObject $newStatus): self
    {
        return new self();
    }
}
