<?php

use App\Support\Money;

it('keeps monetary arithmetic exact in cents', function () {
    expect(Money::decimal(Money::cents('0.10') * 3 + Money::cents('0.20')))->toBe('0.50');
    expect(Money::decimal(Money::cents('99999999.99')))->toBe('99999999.99');
    expect(Money::decimal(Money::cents('1.2')))->toBe('1.20');
});

it('rejects amounts that cannot be stored without rounding', function (string $amount) {
    expect(fn () => Money::cents($amount))->toThrow(InvalidArgumentException::class);
})->with(['-1', '0.001', '1e2', '100000000.00', 'invalid']);
