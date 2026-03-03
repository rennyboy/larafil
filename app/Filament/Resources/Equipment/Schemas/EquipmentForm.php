<?php

namespace App\Filament\Resources\Equipment\Schemas;

use App\Models\School;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Equipment Details')
                    ->schema([
                        Select::make('school_id')
                            ->label('School')
                            ->relationship('school', 'name')
                            ->searchable()
                            ->required()
                            ->visible(fn () => auth()->user()->hasRole('Super Admin'))
                            ->default(fn () => auth()->user()->school_id),

                        TextInput::make('asset_tag')
                            ->label('Asset Tag')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('name')
                            ->label('Equipment Name')
                            ->required()
                            ->maxLength(255),

                        Select::make('equipment_type')
                            ->label('Equipment Type')
                            ->options([
                                'computer' => 'Computer',
                                'printer' => 'Printer',
                                'projector' => 'Projector',
                                'furniture' => 'Furniture',
                                'other' => 'Other',
                            ])
                            ->required(),

                        TextInput::make('brand')
                            ->maxLength(255),

                        TextInput::make('model')
                            ->maxLength(255),

                        TextInput::make('serial_number')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Purchase & Warranty')
                    ->schema([
                        DatePicker::make('purchase_date')
                            ->required(),

                        DatePicker::make('warranty_expiry'),

                        TextInput::make('source_of_fund')
                            ->label('Source of Fund')
                            ->maxLength(255),
                    ])
                    ->columns(3),

                Section::make('Status & Condition')
                    ->schema([
                        Select::make('condition')
                            ->options([
                                'excellent' => 'Excellent',
                                'good' => 'Good',
                                'fair' => 'Fair',
                                'poor' => 'Poor',
                                'non-functional' => 'Non-Functional',
                            ])
                            ->default('good')
                            ->required(),

                        Select::make('status')
                            ->options([
                                'available' => 'Available',
                                'assigned' => 'Assigned',
                                'maintenance' => 'Maintenance',
                                'retired' => 'Retired',
                            ])
                            ->default('available')
                            ->required(),

                        TextInput::make('short_description')
                            ->label('Description')
                            ->maxLength(255),
                    ])
                    ->columns(3),

                Section::make('Remarks')
                    ->schema([
                        Textarea::make('remarks')
                            ->maxLength(1000),
                    ]),
            ]);
    }
}
