<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EnrollmentResource;
use App\Models\Enrollment;
use Filament\Actions\Action;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestEnrollmentsWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $latestIds = Enrollment::query()
            ->latest('enrolled_at')
            ->latest('id')
            ->limit(5)
            ->pluck('id');

        return $table
            ->query(
                Enrollment::query()
                    ->with(['student', 'course'])
                    ->whereIn('id', $latestIds),
            )
            ->heading('Recent Enrollments')
            ->description('Latest student course registrations and current standing.')
            ->headerActions([
                Action::make('viewAll')
                    ->label('View all')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->iconPosition(IconPosition::After)
                    ->url(EnrollmentResource::getUrl())
                    ->color('gray')
                    ->size(Size::Small),
            ])
            ->columns([
                TextColumn::make('student.name')
                    ->label('Student')
                    ->weight(FontWeight::Medium)
                    ->description(fn (Enrollment $record): ?string => $record->student?->student_code),
                TextColumn::make('course.code')
                    ->label('Course')
                    ->badge()
                    ->color('primary')
                    ->fontFamily(FontFamily::Mono)
                    ->description(fn (Enrollment $record): ?string => $record->course?->title),
                TextColumn::make('semester'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'waitlisted' => 'warning',
                        'dropped' => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('enrolled_at')
                    ->label('Enrolled')
                    ->date('M j, Y'),
            ])
            ->defaultSort('enrolled_at', 'desc')
            ->striped()
            ->paginated(false)
            ->recordActions([
                Action::make('open')
                    ->label('Edit')
                    ->url(fn (Enrollment $record): string => EnrollmentResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentCheck)
            ->emptyStateHeading('No enrollments recorded')
            ->emptyStateDescription('Enroll a student in a course to track semester rosters and grades.')
            ->emptyStateActions([
                Action::make('create')
                    ->label('New Enrollment')
                    ->url(EnrollmentResource::getUrl('create')),
            ]);
    }
}
