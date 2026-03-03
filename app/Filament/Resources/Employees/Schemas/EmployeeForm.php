<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\School;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Employee Details')
                    ->schema([
                        Select::make('school_id')
                            ->label('School')
                            ->relationship('school', 'name')
                            ->searchable()
                            ->required()
                            ->visible(fn () => auth()->user()->hasRole('Super Admin'))
                            ->default(fn () => auth()->user()->school_id),

                        TextInput::make('employee_number')
                            ->label('Employee Number')
                            ->required()
                            ->maxLength(255),

                        Select::make('employment_type')
                            ->options([
                                'teaching' => 'Teaching',
                                'non-teaching' => 'Non-Teaching',
                            ])
                            ->required(),

                        TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('position')
                            ->maxLength(255),

                        TextInput::make('department')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Contact & Status')
                    ->schema([
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('contact_number')
                            ->maxLength(50),

                        Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'retired' => 'Retired',
                            ])
                            ->default('active')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
