<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HalaqaNightResource\Pages;
use App\Models\HalaqaNight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HalaqaNightResource extends Resource
{
    protected static ?string $model = HalaqaNight::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Halaqa';

    protected static ?string $modelLabel = 'Islamic Community';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('circle_name')->label('Circle')->required()->maxLength(180),
                Forms\Components\TextInput::make('book_name')->label('Book')->required()->maxLength(180),
                Forms\Components\TextInput::make('host_name')->label('Host')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_on')->label('Next sitting'),
                Forms\Components\Toggle::make('after_isha')->label('After Isha'),
                Forms\Components\TextInput::make('seats')->label('Seats')->numeric(),
                Forms\Components\Textarea::make('topic')->label('Topic')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('circle_name')->label('Circle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('book_name')->label('Book')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('host_name')->label('Host')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next sitting')->date()->sortable(),
                Tables\Columns\IconColumn::make('after_isha')->label('After Isha')->boolean(),
                Tables\Columns\TextColumn::make('seats')->label('Seats')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('topic')->label('Topic')->limit(40)->toggleable(),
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
