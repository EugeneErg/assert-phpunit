<?php

declare(strict_types=1);

use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Pest\Expectations;
use Pest\Expectation;

// the expectations of Pest, where it is installed; the class with them is read only when one is used
if (class_exists(Expectation::class)) {
    (new Expectation(null))->extend(
        'toMatchRule',
        fn(Rule $rule, string $message = ''): Expectation => Expectations::toMatchRule($this, $rule, $message),
    );
}
