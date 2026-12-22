<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers\EnrollmentsRelationManager;
use App\Models\Course;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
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
use UnitEnum;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|UnitEnum|null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'title'];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('is_published', true)->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Course Details')
                    ->icon(Heroicon::OutlinedBookOpen)
                    ->iconColor('primary')
                    ->description('Catalog code, title, department ownership, and assigned instructor.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        TextInput::make('code')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g. CS-101'),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(160)
                            ->placeholder('e.g. Introduction to Algorithms'),
                        Select::make('department_id')
                            ->label('Department')
                            ->relationship('department', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('instructor_id')
                            ->label('Instructor')
                            ->relationship(
                                'instructor',
                                'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('role', 'instructor'),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Section::make('Schedule, Capacity & Visibility')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->iconColor('primary')
                    ->description('Academic level, credit weight, seat cap, and catalog publication.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        ToggleButtons::make('level')
                            ->options([
                                'undergraduate' => 'Undergraduate',
                                'graduate' => 'Graduate',
                                'elective' => 'Elective',
                            ])
                            ->colors([
                                'undergraduate' => 'info',
                                'graduate' => 'warning',
                                'elective' => 'success',
                            ])
                            ->inline()
                            ->required()
                            ->default('undergraduate'),
                        DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required()
                            ->displayFormat('M j, Y'),
                        TextInput::make('credits')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(6)
                            ->default(3)
                            ->required(),
                        TextInput::make('capacity')
                            ->numeric()
                            ->integer()
                            ->minValue(5)
                            ->maxValue(500)
                            ->default(30)
                            ->required(),
                        Toggle::make('is_published')
                            ->label('Published in Catalog')
                            ->default(true),
                        Textarea::make('description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchPlaceholder('Search by course code, title, or instructor...')
            ->columns([
                TextColumn::make('code')
                    ->badge()
                    ->color('primary')
                    ->fontFamily(FontFamily::Mono)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->weight(FontWeight::Medium)
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('instructor.name')
                    ->label('Instructor')
                    ->searchable()
                    ->sortable()
                    ->placeholder('TBA'),
                TextColumn::make('level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'graduate' => 'warning',
                        'elective' => 'success',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                TextColumn::make('enrollments_count')
                    ->counts('enrollments')
                    ->label('Enrolled')
                    ->formatStateUsing(fn ($state, Course $record): string => "{$state} / {$record->capacity}")
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('credits')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('start_date')
                    ->label('Start Date')
                    ->date('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('code', 'asc')
            ->striped()
            ->filters([
                SelectFilter::make('department_id')
                    ->relationship('department', 'name')
                    ->label('Department'),
                SelectFilter::make('level')
                    ->options([
                        'undergraduate' => 'Undergraduate',
                        'graduate' => 'Graduate',
                        'elective' => 'Elective',
                    ]),
                TernaryFilter::make('is_published')
                    ->label('Catalog Visibility'),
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
            ->emptyStateIcon(Heroicon::OutlinedBookOpen)
            ->emptyStateHeading('No courses in catalog')
            ->emptyStateDescription('Create a course and assign a department and instructor to open enrollment.')
            ->emptyStateActions([
                CreateAction::make()->label('Create Course'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            EnrollmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
