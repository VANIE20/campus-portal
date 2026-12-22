<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CourseResource;
use App\Filament\Resources\DepartmentResource;
use App\Filament\Resources\EnrollmentResource;
use App\Filament\Resources\UserResource;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\CarbonInterface;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class CampusStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /**
     * @var int | array<string, ?int> | null
     */
    protected int|array|null $columns = [
        'default' => 1,
        'sm' => 2,
        'xl' => 4,
    ];

    protected function getStats(): array
    {
        $departmentDates = Department::where('is_active', true)->pluck('established_date');
        $studentDates = User::where('role', 'student')->where('is_active', true)->pluck('joined_at');
        $courseDates = Course::where('is_published', true)->pluck('start_date');
        $enrollmentDates = Enrollment::where('status', 'enrolled')->pluck('enrolled_at');

        $activeDepartments = $departmentDates->count();
        $activeStudents = $studentDates->count();
        $publishedCourses = $courseDates->count();
        $activeEnrollments = $enrollmentDates->count();

        return [
            Stat::make('Active Students', (string) $activeStudents)
                ->description("Across {$activeDepartments} active departments")
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('success')
                ->chart($this->buildCumulativeSparkline($studentDates, $activeStudents))
                ->chartColor('success')
                ->url(UserResource::getUrl()),
            Stat::make('Published Courses', (string) $publishedCourses)
                ->description('Open in current catalog')
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('info')
                ->chart($this->buildCumulativeSparkline($courseDates, $publishedCourses))
                ->chartColor('info')
                ->url(CourseResource::getUrl()),
            Stat::make('Departments', (string) $activeDepartments)
                ->description('Active academic units')
                ->descriptionIcon(Heroicon::OutlinedBuildingLibrary)
                ->color('primary')
                ->chart($this->buildCumulativeSparkline($departmentDates, $activeDepartments))
                ->chartColor('primary')
                ->url(DepartmentResource::getUrl()),
            Stat::make('Active Enrollments', (string) $activeEnrollments)
                ->description('Students currently enrolled')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentCheck)
                ->color('warning')
                ->chart($this->buildCumulativeSparkline($enrollmentDates, $activeEnrollments))
                ->chartColor('warning')
                ->url(EnrollmentResource::getUrl()),
        ];
    }

    /**
     * Build a deterministic 6-point cumulative trend from real record dates, or null when empty.
     *
     * @param  Collection<int, mixed>  $dates
     * @return array<int, int>|null
     */
    protected function buildCumulativeSparkline(Collection $dates, int $total, int $points = 6): ?array
    {
        if ($total <= 0) {
            return null;
        }

        $timestamps = $dates
            ->filter(static fn ($value): bool => filled($value))
            ->map(static function ($value): ?int {
                if ($value instanceof CarbonInterface) {
                    return $value->getTimestamp();
                }

                try {
                    return Carbon::parse((string) $value)->getTimestamp();
                } catch (\Throwable) {
                    return null;
                }
            })
            ->filter(static fn (?int $timestamp): bool => $timestamp !== null)
            ->sort()
            ->values();

        if ($timestamps->count() >= 2) {
            $min = $timestamps->first();
            $max = $timestamps->last();

            if ($max > $min) {
                $nullCount = max(0, $total - $timestamps->count());
                $series = [];

                for ($step = 1; $step <= $points; $step++) {
                    $cutoff = $min + (($max - $min) * ($step / $points));
                    $datedUpToStep = $timestamps->filter(
                        static fn (int $timestamp): bool => $timestamp <= $cutoff,
                    )->count();

                    $series[] = $datedUpToStep + ($step === $points ? $nullCount : 0);
                }

                return $series;
            }
        }

        // Fallback when all records share a single date or have null dates: monotonic ramp ending at total.
        $series = [];
        for ($step = 1; $step <= $points; $step++) {
            $series[] = max(1, (int) round($total * ($step / $points)));
        }
        $series[$points - 1] = $total;

        return $series;
    }
}
