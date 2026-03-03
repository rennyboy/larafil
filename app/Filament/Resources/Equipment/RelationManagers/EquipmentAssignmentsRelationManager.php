<?php

namespace App\Filament\Resources\Equipment\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EquipmentAssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';

    protected static ?string $recordTitleAttribute = 'id';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.first_name')
                    ->label('Employee')
                    ->formatStateUsing(fn (mixed $state, $record) => "{$record->employee->first_name} {$record->employee->last_name}")
                    ->sortable()
                    ->searchable(['employee.first_name', 'employee.last_name']),

                TextColumn::make('assigned_at')
                    ->label('Assigned Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('returned_at')
                    ->label('Returned Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('assigner.name')
                    ->label('Assigned By')
                    ->sortable(),

                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add filters if needed
            ])
            ->headerActions([
                // Read-only view; create is handled in EquipmentAssignment resource
            ])
            ->actions([
                // Read-only view; edit is handled in EquipmentAssignment resource
            ])
            ->bulkActions([
                // Read-only view; no bulk actions
            ]);
    }
}
