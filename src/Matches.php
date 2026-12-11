<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit;

use EugeneErg\Assert\Rule;
use EugeneErg\Assert\Violation;
use Override;
use PHPUnit\Framework\Constraint\Constraint;

/**
 * A constraint of PHPUnit: the value passes a rule of eugene-erg/assert. A failure lists every violation:
 *
 *     Failed asserting that the value matches the rule.
 *     - lines[2].qty must be less than or equal to lines[2].limit
 *     - email must be an email address
 */
final class Matches extends Constraint
{
    /** @var list<Violation> the violations of the last value checked */
    private array $violations = [];

    public function __construct(public readonly Rule $rule) {}

    public static function rule(Rule $rule): self
    {
        return new self($rule);
    }

    #[Override]
    public function toString(): string
    {
        return 'matches the rule';
    }

    #[Override]
    protected function matches(mixed $other): bool
    {
        $this->violations = $this->rule->violations($other);

        return $this->violations === [];
    }

    /**
     * The value itself is not written: a response of an API is long, the violations say what is wrong.
     */
    #[Override]
    protected function failureDescription(mixed $other): string
    {
        return 'the value ' . $this->toString();
    }

    #[Override]
    protected function additionalFailureDescription(mixed $other): string
    {
        return implode("\n", array_map(static fn(Violation $violation): string => '- ' . $violation->message, $this->violations));
    }
}
