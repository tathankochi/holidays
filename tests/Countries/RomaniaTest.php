<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate romanian holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ro')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();

});

it('has epiphany and saint john as holidays since 2024', function () {
    expect(Holidays::for(country: 'ro', year: 2023)->isHoliday('2023-01-06'))->toBeFalse();
    expect(Holidays::for(country: 'ro', year: 2024)->isHoliday('2024-01-06'))->toBeTrue();
    expect(Holidays::for(country: 'ro', year: 2023)->isHoliday('2023-01-07'))->toBeFalse();
    expect(Holidays::for(country: 'ro', year: 2024)->isHoliday('2024-01-07'))->toBeTrue();
});
