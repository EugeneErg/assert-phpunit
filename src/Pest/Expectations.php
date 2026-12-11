<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit\Pest;

use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Matches;
use Pest\Expectation;
use PHPUnit\Framework\Assert;

/**
 * The expectation of Pest: expect($response->json())->toMatchRule($rule); ->not->toMatchRule() works too.
 */
final class Expectations
{
    /**
     * Adds the expectation where Pest is installed; registered when the package is loaded.
     */
    public static function register(): void
    {
        if (!class_exists(Expectation::class)) {
            return;
        }

        (new Expectation(null))->extend('toMatchRule', function (Rule $rule, string $message = ''): mixed {
            /** @var Expectation<mixed> $expectation Pest binds the closure to the expectation */
            $expectation = $this;
            Assert::assertThat($expectation->value, new Matches($rule), $message);

            return $expectation;
        });
    }
}
