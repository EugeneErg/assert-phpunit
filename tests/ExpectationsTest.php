<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit\Tests;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Matches;
use EugeneErg\AssertPhpUnit\Pest\Expectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(Expectations::class)]
#[UsesClass(Matches::class)]
final class ExpectationsTest extends TestCase
{
    public function testExpects(): void
    {
        (new Expectations())->boot();

        // the expectations of Pest are magic: the analyser does not see them
        // @phpstan-ignore method.notFound, property.nonObject, method.nonObject
        expect(['id' => 'a'])->toMatchRule(self::rule())->not->toMatchRule(Assert::key('id')->isInteger());
    }

    public function testListsEveryViolation(): void
    {
        (new Expectations())->boot();

        try {
            // @phpstan-ignore method.notFound
            expect(['id' => 1])->toMatchRule(self::rule(), 'An order.');
        } catch (ExpectationFailedException $exception) {
            self::assertSame("An order.\nFailed asserting that the value matches the rule.\n- id must be of type string, int given", $exception->getMessage());

            return;
        }

        self::fail('The expectation passed.');
    }

    private static function rule(): Rule
    {
        return Assert::key('id')->isString();
    }
}
