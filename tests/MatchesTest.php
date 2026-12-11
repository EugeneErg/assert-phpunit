<?php

declare(strict_types=1);

namespace EugeneErg\AssertPhpUnit\Tests;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertPhpUnit\Matches;
use EugeneErg\AssertPhpUnit\Tests\Fixtures\Asserting;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(Matches::class)]
#[CoversClass(Asserting::class)]
final class MatchesTest extends TestCase
{
    public function testPasses(): void
    {
        Asserting::assertMatchesRule(self::order(), ['id' => 'a', 'qty' => 1]);
        self::assertThat(['id' => 'a', 'qty' => 1], Matches::rule(self::order()));
    }

    public function testListsEveryViolation(): void
    {
        try {
            Asserting::assertMatchesRule(self::order(), ['id' => 1, 'qty' => 0], 'An order.');
        } catch (ExpectationFailedException $exception) {
            self::assertSame(
                "An order.\nFailed asserting that the value matches the rule.\n- id must be of type string, int given\n- qty must be greater than 0",
                $exception->getMessage(),
            );

            return;
        }

        self::fail('The assertion passed.');
    }

    public function testNegated(): void
    {
        Asserting::assertNotMatchesRule(self::order(), ['id' => 1, 'qty' => 1]);

        try {
            Asserting::assertNotMatchesRule(self::order(), ['id' => 'a', 'qty' => 1], 'Not an order.');
        } catch (ExpectationFailedException $exception) {
            self::assertSame("Not an order.\nFailed asserting that the value does not match the rule.", $exception->getMessage());

            return;
        }

        self::fail('The assertion passed.');
    }

    /**
     * @param list<string> $lines
     */
    #[DataProvider('provideRemembersTheLastValueCases')]
    public function testRemembersTheLastValue(mixed $first, mixed $second, array $lines): void
    {
        $matches = Matches::rule(self::order());
        $matches->evaluate($first, returnResult: true);

        try {
            $matches->evaluate($second);
        } catch (ExpectationFailedException $exception) {
            self::assertSame(['Failed asserting that the value matches the rule.', ...$lines], explode("\n", $exception->getMessage()));

            return;
        }

        self::fail('The assertion passed.');
    }

    /**
     * @return iterable<string, array{mixed, mixed, list<string>}>
     */
    public static function provideRemembersTheLastValueCases(): iterable
    {
        yield 'a failure after a failure' => [['id' => 1, 'qty' => 1], ['id' => 'a', 'qty' => 0], ['- qty must be greater than 0']];

        yield 'a failure after a pass' => [['id' => 'a', 'qty' => 1], ['id' => 'a', 'qty' => 0], ['- qty must be greater than 0']];
    }

    public function testCounts(): void
    {
        self::assertCount(1, Matches::rule(self::order()));
        self::assertSame('matches the rule', Matches::rule(self::order())->toString());
        self::assertSame(self::order()::class, Matches::rule(self::order())->rule::class);
    }

    private static function order(): Rule
    {
        return Assert::all(Assert::key('id')->isString(), Assert::key('qty')->isInteger()->positive());
    }
}
