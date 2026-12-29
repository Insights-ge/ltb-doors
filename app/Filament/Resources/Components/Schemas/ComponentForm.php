<?php

namespace App\Filament\Resources\Components\Schemas;

use App\Enums\ComponentType;
use App\Enums\DoorColor;
use App\Models\Component;
use App\Models\Infill;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Unique;

class ComponentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('components.form.general_section'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('type')
                            ->label(__('components.form.type'))
                            ->placeholder(__('components.form.placeholders.type'))
                            ->options(ComponentType::class)
                            ->searchable()
                            ->live()
                            ->disabledOn(Operation::Edit)
                            ->required(),
                        TextInput::make('code')
                            ->label(__('components.form.code'))
                            ->placeholder(__('components.form.placeholders.code'))
                            ->maxLength(255)
                            ->required(),
                        Textarea::make('description')
                            ->label(__('components.form.description'))
                            ->placeholder(__('components.form.placeholders.description'))
                            ->maxLength(255)
                            ->rows(2)
                            ->columnSpanFull()
                            ->required(),
                        Select::make('color')
                            ->label(__('components.form.color'))
                            ->placeholder(__('components.form.placeholders.color'))
                            ->options(DoorColor::class)
                            ->searchable(),
                        Select::make('incompatibleInfills')
                            ->label(__('infills.incompatible_infills'))
                            ->placeholder(__('components.form.placeholders.incompatible_infills'))
                            ->relationship('incompatibleInfills', 'description')
                            ->getOptionLabelFromRecordUsing(fn (Infill $record): string => "{$record->code} | {$record->description} | {$record->unique_code}")
                            ->multiple()->searchable(['code', 'description', 'unique_code'])->preload()
                            ->columnSpanFull(),
                        TextInput::make('unique_code')
                            ->label(__('components.form.unique_code'))
                            ->placeholder(__('components.form.placeholders.unique_code'))
                            ->maxLength(255)
                            ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get): Unique => self::scopeToType($rule, $get->enum('type', ComponentType::class)))
                            ->required(),
                    ]),
                Section::make(__('components.form.side_profile_section'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->visible(fn (Get $get, ?Component $record): bool => ($record->type ?? $get->enum('type', ComponentType::class)) === ComponentType::SideProfile)
                    ->schema([
                        self::sideProfileDimension('height_deduction'),
                        self::sideProfileDimension('overlap_width'),
                        self::sideProfileDimension('infill_height_deduction'),
                        TextInput::make('infill_width_deduction_coefficient')
                            ->label(__('components.form.infill_width_deduction_coefficient'))
                            ->placeholder('0.00')
                            ->suffixIcon(fn (): HtmlString => new HtmlString(
                                view('filament.components.infill-width-formula-tooltip')->render(),
                            ))
                            ->numeric()
                            ->rule('decimal:0,2')
                            ->minValue(0)
                            ->maxValue(99_999.99)
                            ->disabledOn(Operation::Edit),
                    ]),
            ]);
    }

    private static function sideProfileDimension(string $field): TextInput
    {
        return TextInput::make($field)
            ->label(__("components.form.{$field}"))
            ->placeholder('0')
            ->integer()
            ->minValue(0)
            ->maxValue(65_535)
            ->disabledOn(Operation::Edit);
    }

    /**
     * The same unique code may exist once per component type (e.g. a profile used as top rail and as partition).
     */
    private static function scopeToType(Unique $rule, ?BackedEnum $type): Unique
    {
        return $rule->where('type', $type?->value);
    }
}
