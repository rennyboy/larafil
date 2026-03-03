<?php

namespace App\Filament\Resources\Equipment\Tables;

use App\Models\Equipment;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EquipmentTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query): Builder {
                $user = auth()->user();

                if (! $user->hasRole('Super Admin')) {
                    $query->where('school_id', $user->school_id);
                }

                return $query->with('school');
            })
            ->columns([
                TextColumn::make('asset_tag')
                    ->label('Asset Tag')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Equipment Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('equipment_type')
                    ->label('Type')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('brand')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('condition')
                    ->badge()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('school.name')
                    ->label('School')
                    ->sortable()
                    ->visible(fn () => auth()->user()->hasRole('Super Admin')),

                TextColumn::make('purchase_date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->date()
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('equipment_type')
                    ->label('Equipment Type')
                    ->options([
                        'computer' => 'Computer',
                        'printer' => 'Printer',
                        'projector' => 'Projector',
                        'furniture' => 'Furniture',
                        'other' => 'Other',
                    ]),

                SelectFilter::make('condition')
                    ->options([
                        'excellent' => 'Excellent',
                        'good' => 'Good',
                        'fair' => 'Fair',
                        'poor' => 'Poor',
                        'non-functional' => 'Non-Functional',
                    ]),

                SelectFilter::make('status')
                    ->options([
                        'available' => 'Available',
                        'assigned' => 'Assigned',
                        'maintenance' => 'Maintenance',
                        'retired' => 'Retired',
                    ]),

                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
