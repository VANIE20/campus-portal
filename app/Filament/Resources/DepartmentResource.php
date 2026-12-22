<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartmentResource\Pages;
use App\Filament\Resources\DepartmentResource\RelationManagers\CoursesRelationManager;
use App\Filament\Resources\DepartmentResource\RelationManagers\UsersRelationManager;
use App\Models\Department;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|UnitEnum|null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'name', 'building'];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'gray';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Department Identity')
                    ->icon(Heroicon::OutlinedBuildingLibrary)
                    ->iconColor('primary')
                    ->description('Department code, campus location, and visual chart accent.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        TextInput::make('code')
                            ->required()
                            ->maxLength(16)
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g. CS'),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(120)
                            ->placeholder('e.g. Computer Science'),
                        TextInput::make('building')
                            ->maxLength(100)
                            ->placeholder('e.g. Turing Hall, Room 200'),
                        ColorPicker::make('accent_color')
                            ->label('Accent Color')
                            ->hex()
                            ->required()
                            ->default('#0d9488')
                            ->helperText('Displayed in tables and the enrollment chart.'),
                    ]),
                Section::make('Details & Status')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->iconColor('primary')
                    ->description('Founding date, operational availability, and academic overview.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        DatePicker::make('established_date')
                            ->label('Established Date')
                            ->maxDate(now())
                            ->displayFormat('M j, Y'),
                        Toggle::make('is_active')
                            ->label('Active Department')
                            ->default(true),
                        Textarea::make('description')
                            ->rows(3)
                            ->maxLength(600)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchPlaceholder('Search by code, department, or building...')
            ->columns([
                ColorColumn::make('accent_color')
                    ->label('Color'),
                TextColumn::make('code')
                    ->badge()
                    ->color('primary')
                    ->fontFamily(FontFamily::Mono)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->weight(FontWeight::Medium)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('building')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('courses_count')
                    ->counts('courses')
                    ->label('Courses')
                    ->numeric()
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Members')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('established_date')
                    ->date('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('code', 'asc')
            ->striped()
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Department Status'),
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
            ->emptyStateIcon(Heroicon::OutlinedBuildingLibrary)
            ->emptyStateHeading('No departments yet')
            ->emptyStateDescription('Create academic departments to organize courses, faculty, and students.')
            ->emptyStateActions([
                CreateAction::make()->label('New Department'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CoursesRelationManager::class,
            UsersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
