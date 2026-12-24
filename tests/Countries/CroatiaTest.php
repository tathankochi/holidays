<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate croatian holidays', function (int $year) {
    CarbonImmutable::setTestNow("{$year}-01-01");

    $holidays = Holidays::for(country: 'hr', year: $year)->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
})->with([2024, 2025, 2026, 2027]);

it('uses the croatian holidays of before 2020', function () {
    $holidays = Holidays::for(country: 'hr', year: 2019);

    expect($holidays->getName('2019-06-25'))->toBe('Dan državnosti');
    expect($holidays->getName('2019-10-08'))->toBe('Dan neovisnosti');
    expect($holidays->isHoliday('2019-05-30'))->toBeFalse();
    expect($holidays->isHoliday('2019-11-18'))->toBeFalse();

    $holidays = Holidays::for(country: 'hr', year: 2020);

    expect($holidays->getName('2020-05-30'))->toBe('Dan državnosti');
    expect($holidays->isHoliday('2020-06-25'))->toBeFalse();
    expect($holidays->isHoliday('2020-10-08'))->toBeFalse();
    expect($holidays->isHoliday('2020-11-18'))->toBeTrue();
});
