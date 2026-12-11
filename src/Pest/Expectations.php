<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit\Pest;

use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Matches;
use Pest\Expectation;
use PHPUnit\Framework\Assert;

/**
 * The expectations this package adds to Pest; src/register.php adds them when Pest is installed.
 */
final class Expectations
{
    /**
     * expect($response->json())->toMatchRule($rule); ->not->toMatchRule() works too.
     *
     * @template T
     *
     * @param Expectation<T> $expectation
     *
     * @return Expectation<T>
     */
    public static function toMatchRule(Expectation $expectation, Rule $rule, string $message = ''): Expectation
    {
        Assert::assertThat($expectation->value, new Matches($rule), $message);

        return $expectation;
    }
}
