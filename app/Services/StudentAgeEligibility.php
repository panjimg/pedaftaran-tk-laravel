<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class StudentAgeEligibility
{
    public static function ageOnAcademicYearStart(CarbonInterface $birthDate, string $academicYearName): ?int
    {
        $year = (int) substr($academicYearName, 0, 4);
        if ($year < 1900) {
            return null;
        }

        return $birthDate->diffInYears(Carbon::create($year, 7, 1));
    }

    public static function isEligible(?int $age, string $targetClass): bool
    {
        return $age !== null && in_array($age, match ($targetClass) {
            'TK-A' => [4, 5],
            'TK-B' => [5, 6],
            default => [],
        }, true);
    }
}
