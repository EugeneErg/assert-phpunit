<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit\Pest;

use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Matches;
use Override;
use Pest\Contracts\Plugins\Bootable;
use Pest\Expectation;
use PHPUnit\Framework\Assert;

/**
 * The expectation of Pest: expect($response->json())->toMatchRule($rule); ->not->toMatchRule() works too.
 * A plugin of Pest: Pest boots it by itself, from "extra.pest.plugins" of composer.json.
 */
final class Expectations implements Bootable
{
    #[Override]
    public function boot(): void
    {
        (new Expectation(null))->extend('toMatchRule', function (Rule $rule, string $message = ''): mixed {
            // Pest binds the closure to the expectation
            Assert::assertThat($this->value, new Matches($rule), $message);

            return $this;
        });
    }
}
