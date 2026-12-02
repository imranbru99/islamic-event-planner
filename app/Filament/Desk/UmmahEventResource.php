<?php

namespace App\Filament\Desk;

use App\Filament\Desk\UmmahEventResource\Pages;
use App\Models\UmmahEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UmmahEventResource extends Resource
{
    protected static ?string $model = UmmahEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events';

    protected static ?string $modelLabel = 'Islamic Event Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('event_name')->label('Event')->required()->maxLength(180),
                Forms\Components\Select::make('kind')->label('Kind')->options(['halaqa' => 'Halaqa', 'janazah' => 'Janazah', 'iftar' => 'Iftar', 'class' => 'Class', 'nikah' => 'Nikah'])->required(),
                Forms\Components\DateTimePicker::make('meets_on')->label('When'),
                Forms\Components\TextInput::make('masjid_name')->label('Masjid')->required()->maxLength(180),
                Forms\Components\TextInput::make('expected')->label('Expected')->numeric(),
                Forms\Components\Toggle::make('confirmed')->label('Confirmed'),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_name')->label('Event')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kind')->label('Kind')->badge()->searchable(),
                Tables\Columns\TextColumn::make('meets_on')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('masjid_name')->label('Masjid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expected')->label('Expected')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Confirmed')->boolean(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
