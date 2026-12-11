<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit;

use EugeneErg\Assert\Rule;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\Constraint\LogicalNot;
use PHPUnit\Framework\ExpectationFailedException;

/**
 * Assertions on rules of eugene-erg/assert, for a test case that uses the trait.
 */
trait AssertsRules
{
    /**
     * @throws ExpectationFailedException with every violation
     */
    public static function assertMatchesRule(Rule $rule, mixed $actual, string $message = ''): void
    {
        Assert::assertThat($actual, new Matches($rule), $message);
    }

    /**
     * @throws ExpectationFailedException
     */
    public static function assertNotMatchesRule(Rule $rule, mixed $actual, string $message = ''): void
    {
        Assert::assertThat($actual, new LogicalNot(new Matches($rule)), $message);
    }
}
