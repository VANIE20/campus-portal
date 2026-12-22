<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CourseResource;
use App\Filament\Resources\EnrollmentResource;
use App\Filament\Resources\UserResource;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class CampusWelcomeWidget extends Widget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.campus-welcome-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $hour = (int) now()->format('G');
        $salutation = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        $userName = trim((string) (auth()->user()?->name ?? ''));
        $displayName = $userName !== '' ? $userName : 'Registrar';

        return [
            'greeting' => "{$salutation}, {$displayName}",
            'dateLabel' => now()->format('l, F j, Y'),
            'termLabel' => 'Fall 2026 · Academic Year 2026–2027',
            'actions' => [
                [
                    'label' => 'New Enrollment',
                    'url' => EnrollmentResource::getUrl('create'),
                    'icon' => Heroicon::OutlinedPlus,
                    'primary' => true,
                ],
                [
                    'label' => 'Create Course',
                    'url' => CourseResource::getUrl('create'),
                    'icon' => Heroicon::OutlinedBookOpen,
                    'primary' => false,
                ],
                [
                    'label' => 'Add User',
                    'url' => UserResource::getUrl('create'),
                    'icon' => Heroicon::OutlinedUserPlus,
                    'primary' => false,
                ],
            ],
        ];
    }
}
