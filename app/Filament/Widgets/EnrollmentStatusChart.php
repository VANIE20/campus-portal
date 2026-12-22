<?php

namespace App\Filament\Widgets;

use App\Models\Enrollment;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class EnrollmentStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    public ?string $filter = 'all';

    protected ?string $heading = 'Enrollment Standing';

    protected ?string $description = 'Breakdown of student registrations by current academic status.';

    protected ?string $maxHeight = '280px';

    protected string|BackedEnum|null $emptyStateIcon = Heroicon::OutlinedChartPie;

    protected ?string $emptyStateHeading = 'No enrollment statuses yet';

    protected ?string $emptyStateDescription = 'Status distribution will appear once students enroll in courses.';

    protected function getType(): string
    {
        return 'doughnut';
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

    public function isEmpty(): bool
    {
        return $this->getStatusCounts()->sum() === 0;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $counts = $this->getStatusCounts();

        return [
            'datasets' => [
                [
                    'label' => 'Enrollments',
                    'data' => [
                        $counts['enrolled'],
                        $counts['completed'],
                        $counts['waitlisted'],
                        $counts['dropped'],
                    ],
                    'backgroundColor' => [
                        '#0284c7',
                        '#059669',
                        '#d97706',
                        '#e11d48',
                    ],
                    'borderWidth' => 2,
                    'borderColor' => 'transparent',
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => ['Enrolled', 'Completed', 'Waitlisted', 'Dropped'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'cutout' => '66%',
            'scales' => [
                'x' => [
                    'display' => false,
                ],
                'y' => [
                    'display' => false,
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'boxWidth' => 8,
                        'padding' => 16,
                    ],
                ],
            ],
        ];
    }

    public function getChartAssistiveContent(): string|View|Htmlable|null
    {
        $counts = $this->getStatusCounts();

        if ($counts->sum() === 0) {
            return 'No enrollments recorded.';
        }

        return sprintf(
            'Enrolled: %d, Completed: %d, Waitlisted: %d, Dropped: %d',
            $counts['enrolled'],
            $counts['completed'],
            $counts['waitlisted'],
            $counts['dropped'],
        );
    }

    /**
     * @return Collection<string, int>
     */
    protected function getStatusCounts(): Collection
    {
        $rawCounts = Enrollment::query()
            ->when(
                filled($this->filter) && $this->filter !== 'all',
                fn ($query) => $query->where('semester', $this->filter),
            )
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect([
            'enrolled' => (int) ($rawCounts['enrolled'] ?? 0),
            'completed' => (int) ($rawCounts['completed'] ?? 0),
            'waitlisted' => (int) ($rawCounts['waitlisted'] ?? 0),
            'dropped' => (int) ($rawCounts['dropped'] ?? 0),
        ]);
    }
}
