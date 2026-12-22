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
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CampusStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $activeDepartments = Department::where('is_active', true)->count();
        $activeStudents = User::where('role', 'student')->where('is_active', true)->count();
        $publishedCourses = Course::where('is_published', true)->count();
        $activeEnrollments = Enrollment::where('status', 'enrolled')->count();

        return [
            Stat::make('Active Students', (string) $activeStudents)
                ->description("Across {$activeDepartments} active departments")
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('success')
                ->url(UserResource::getUrl()),
            Stat::make('Published Courses', (string) $publishedCourses)
                ->description('Open in current catalog')
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('info')
                ->url(CourseResource::getUrl()),
            Stat::make('Departments', (string) $activeDepartments)
                ->description('Active academic units')
                ->descriptionIcon(Heroicon::OutlinedBuildingLibrary)
                ->color('primary')
                ->url(DepartmentResource::getUrl()),
            Stat::make('Active Enrollments', (string) $activeEnrollments)
                ->description('Students currently enrolled')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentCheck)
                ->color('warning')
                ->url(EnrollmentResource::getUrl()),
        ];
    }
}
