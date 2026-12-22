<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use App\Models\Enrollment;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class EnrollmentsByDepartmentChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    public ?string $filter = 'all';

    protected ?string $heading = 'Enrollments by Department';

    protected ?string $description = 'Total student enrollments grouped by academic department.';

    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * @return array<string, string>
     */
    protected function getFilters(): ?array
    {
        return [
            'all' => 'All Semesters',
            'Fall 2026' => 'Fall 2026',
            'Spring 2027' => 'Spring 2027',
            'Summer 2027' => 'Summer 2027',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $rows = $this->getDepartmentEnrollmentCounts();

        return [
            'datasets' => [
                [
                    'label' => 'Enrollments',
                    'data' => $rows->pluck('count')->all(),
                    'backgroundColor' => $rows->pluck('color')->all(),
                    'borderRadius' => 5,
                    'maxBarThickness' => 38,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => $rows->pluck('name')->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    public function getChartAssistiveContent(): string|View|Htmlable|null
    {
        $rows = $this->getDepartmentEnrollmentCounts();

        if ($rows->sum('count') === 0) {
            return 'No enrollments recorded.';
        }

        return $rows
            ->map(static fn (array $row): string => "{$row['name']}: {$row['count']}")
            ->implode(', ');
    }

    /**
     * @return Collection<int, array{name: string, color: string, count: int}>
     */
    protected function getDepartmentEnrollmentCounts(): Collection
    {
        $counts = Enrollment::query()
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->when(
                filled($this->filter) && $this->filter !== 'all',
                fn ($query) => $query->where('enrollments.semester', $this->filter),
            )
            ->selectRaw('courses.department_id, COUNT(*) as total')
            ->groupBy('courses.department_id')
            ->pluck('total', 'department_id');

        return Department::query()
            ->orderBy('code')
            ->get()
            ->map(static fn (Department $department): array => [
                'name' => $department->name,
                'color' => $department->accent_color ?: '#0d9488',
                'count' => (int) ($counts[$department->id] ?? 0),
            ]);
    }
}
