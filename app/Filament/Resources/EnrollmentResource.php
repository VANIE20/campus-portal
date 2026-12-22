<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnrollmentResource\Pages;
use App\Models\Course;
use App\Models\Enrollment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;
use UnitEnum;

class EnrollmentResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static string|UnitEnum|null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'semester';

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['semester', 'student.name', 'course.code', 'course.title'];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'enrolled')->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student & Course')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->iconColor('primary')
                    ->description('Pair a student with a course section and academic semester.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        Select::make('user_id')
                            ->label('Student')
                            ->relationship(
                                'student',
                                'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('role', 'student'),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('course_id')
                            ->label('Course')
                            ->relationship('course', 'title')
                            ->getOptionLabelFromRecordUsing(fn (Course $record): string => "{$record->code} — {$record->title}")
                            ->searchable(['code', 'title'])
                            ->preload()
                            ->required()
                            ->unique(
                                table: 'enrollments',
                                column: 'course_id',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule
                                    ->where('user_id', $get('user_id'))
                                    ->where('semester', $get('semester')),
                            )
                            ->validationMessages([
                                'unique' => 'This student is already enrolled in this course for the selected semester.',
                            ]),
                        Select::make('semester')
                            ->options([
                                'Fall 2026' => 'Fall 2026',
                                'Spring 2027' => 'Spring 2027',
                                'Summer 2027' => 'Summer 2027',
                            ])
                            ->required()
                            ->default('Fall 2026'),
                        DatePicker::make('enrolled_at')
                            ->label('Enrollment Date')
                            ->required()
                            ->default(now())
                            ->displayFormat('M j, Y'),
                    ]),
                Section::make('Status & Academic Standing')
                    ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                    ->iconColor('primary')
                    ->description('Registration standing, recorded grade, and financial aid status.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        ToggleButtons::make('status')
                            ->options([
                                'enrolled' => 'Enrolled',
                                'completed' => 'Completed',
                                'waitlisted' => 'Waitlisted',
                                'dropped' => 'Dropped',
                            ])
                            ->colors([
                                'enrolled' => 'info',
                                'completed' => 'success',
                                'waitlisted' => 'warning',
                                'dropped' => 'danger',
                            ])
                            ->icons([
                                'enrolled' => Heroicon::OutlinedClock,
                                'completed' => Heroicon::OutlinedCheckCircle,
                                'waitlisted' => Heroicon::OutlinedExclamationTriangle,
                                'dropped' => Heroicon::OutlinedXCircle,
                            ])
                            ->inline()
                            ->required()
                            ->default('enrolled'),
                        Select::make('grade')
                            ->options([
                                'A' => 'A',
                                'A-' => 'A-',
                                'B+' => 'B+',
                                'B' => 'B',
                                'C+' => 'C+',
                                'C' => 'C',
                                'D' => 'D',
                                'F' => 'F',
                                'IP' => 'In Progress',
                            ])
                            ->nullable()
                            ->placeholder('Pending'),
                        Toggle::make('scholarship_applied')
                            ->label('Scholarship / Aid Applied')
                            ->default(false),
                        Textarea::make('notes')
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchPlaceholder('Search by student, course code, or semester...')
            ->columns([
                TextColumn::make('student.name')
                    ->label('Student')
                    ->weight(FontWeight::Medium)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('course.code')
                    ->label('Course Code')
                    ->badge()
                    ->color('primary')
                    ->fontFamily(FontFamily::Mono)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->limit(32),
                TextColumn::make('semester')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'waitlisted' => 'warning',
                        'dropped' => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                TextColumn::make('grade')
                    ->badge()
                    ->color('gray')
                    ->placeholder('Pending')
                    ->sortable(),
                TextColumn::make('enrolled_at')
                    ->label('Enrolled')
                    ->date('M j, Y')
                    ->sortable(),
                IconColumn::make('scholarship_applied')
                    ->label('Scholarship')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('enrolled_at', 'desc')
            ->striped()
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'enrolled' => 'Enrolled',
                        'completed' => 'Completed',
                        'waitlisted' => 'Waitlisted',
                        'dropped' => 'Dropped',
                    ]),
                SelectFilter::make('semester')
                    ->options([
                        'Fall 2026' => 'Fall 2026',
                        'Spring 2027' => 'Spring 2027',
                        'Summer 2027' => 'Summer 2027',
                    ]),
                SelectFilter::make('course_id')
                    ->relationship('course', 'code')
                    ->label('Course'),
                TernaryFilter::make('scholarship_applied')
                    ->label('Scholarship'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentCheck)
            ->emptyStateHeading('No enrollments recorded')
            ->emptyStateDescription('Enroll a student in a course to track semester rosters and grades.')
            ->emptyStateActions([
                CreateAction::make()->label('New Enrollment'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEnrollments::route('/'),
            'create' => Pages\CreateEnrollment::route('/create'),
            'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }
}
