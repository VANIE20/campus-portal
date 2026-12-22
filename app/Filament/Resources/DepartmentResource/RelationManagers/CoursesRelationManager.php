<?php

namespace App\Filament\Resources\DepartmentResource\RelationManagers;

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
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CoursesRelationManager extends RelationManager
{
    protected static string $relationship = 'courses';

    protected static ?string $title = 'Courses';

    protected static string|BackedEnum|null $icon = Heroicon::OutlinedBookOpen;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                TextInput::make('title')
                    ->required()
                    ->maxLength(160),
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('instructor.name')
                    ->label('Instructor')
                    ->placeholder('TBA')
                    ->sortable(),
                TextColumn::make('level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'graduate' => 'warning',
                        'elective' => 'success',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                TextColumn::make('capacity')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('code', 'asc')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
