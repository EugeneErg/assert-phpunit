# eugene-erg/assert-phpunit

Rules of [eugene-erg/assert](https://github.com/EugeneErg/Assert) as assertions of PHPUnit and expectations of Pest. A failure lists every violation, not "false is not true":

```
Failed asserting that the value matches the rule.
- lines[2].qty must be less than or equal to lines[2].limit
- email must be an email address
```

```bash
composer require --dev eugene-erg/assert-phpunit
```

## PHPUnit

```php
use EugeneErg\AssertPhpUnit\AssertsRules;
use EugeneErg\AssertPhpUnit\Matches;

final class OrderApiTest extends TestCase
{
    use AssertsRules;

    public function testShowsAnOrder(): void
    {
        $response = $this->get('/orders/1');

        self::assertMatchesRule(Assert::attributes(OrderResponse::class), $response->json());
        self::assertNotMatchesRule(Assert::key('error')->exists(), $response->json());

        // or without the trait: Assertions::assertMatchesRule(...); or the constraint itself
        self::assertThat($response->json(), Matches::rule(Assert::attributes(OrderResponse::class)));
    }
}
```

## Pest

Added by itself where Pest is installed:

```php
expect($response->json())->toMatchRule(Assert::attributes(OrderResponse::class));
expect($response->json())->not->toMatchRule(Assert::key('error')->exists());
```

## Tests of the contract

With [eugene-erg/assert-open-api](https://github.com/EugeneErg/assert-open-api), the rule comes from the OpenAPI document: a test checks that the response is what the documentation promises.

```php
$rule = (new SchemaImporter())->import($document->components->schemas['Order'])->rule;

expect($response->json())->toMatchRule($rule);
```

## Development

`composer check` runs the code style, PHPStan (max, strict), the tests and the mutation testing (100%).

## License

[MIT](LICENSE)
