<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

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
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $title = 'Course Enrollments';

    protected static string|BackedEnum|null $icon = Heroicon::OutlinedClipboardDocumentCheck;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                            ->where('user_id', $this->getOwnerRecord()->getKey())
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course.code')
                    ->label('Course Code')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('semester')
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
            ])
            ->defaultSort('enrolled_at', 'desc')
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
