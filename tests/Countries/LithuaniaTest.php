<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate lithuanian holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'lt')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('has all souls day as a holiday since 2020', function () {
    expect(Holidays::for(country: 'lt', year: 2019)->isHoliday('2019-11-02'))->toBeFalse();
    expect(Holidays::for(country: 'lt', year: 2020)->isHoliday('2020-11-02'))->toBeTrue();
});
