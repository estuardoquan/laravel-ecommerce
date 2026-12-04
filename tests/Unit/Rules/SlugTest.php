<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Rules;

use EQ\Laravel\Ecommerce\Rules\Rule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class SlugTest extends TestCase
{
    public static function invalidSlugs(): array
    {
        return [
            'upper case or special char' => ['bad.slug', 'The :attribute must be a valid slug (lowercase letters, numbers, and single hyphens only).'],
            'begins with hyphen' => ['-bad-slug', 'The :attribute must not begin with hyphens.'],
            'ends with hyphen' => ['bad-slug-', 'The :attribute must not end with hyphens.'],
            'double hyphen' => ['bad--slug', 'The :attribute must not contain double hyphens.'],
        ];
    }

    #[Test]
    #[DataProvider('invalidSlugs')]
    public function invalid_slugs_fail(string $slug, string $message): void
    {
        $this->assertContains($message, $this->failures($slug));
    }

    #[Test]
    public function valid_slug_passes(): void
    {
        $this->assertSame([], $this->failures('good-slug-1'));
    }

    private function failures(string $slug): array
    {
        $failures = [];

        Rule::slug()->validate('slug', $slug, function (string $message) use (&$failures) {
            $failures[] = $message;
        });

        return $failures;
    }
}
