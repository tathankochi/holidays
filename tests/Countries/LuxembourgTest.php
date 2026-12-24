<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate luxembourgish holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'lu')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('has europe day as a holiday since 2019', function () {
    expect(Holidays::for(country: 'lu', year: 2018)->isHoliday('2018-05-09'))->toBeFalse();
    expect(Holidays::for(country: 'lu', year: 2019)->isHoliday('2019-05-09'))->toBeTrue();
});
