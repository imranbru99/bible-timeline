<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TimelineEventResource\Pages;
use App\Models\TimelineEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimelineEventResource extends Resource
{
    protected static ?string $model = TimelineEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Timeline';

    protected static ?string $modelLabel = 'Bible Timeline';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('event_name')->label('Event')->required()->maxLength(180),
                Forms\Components\TextInput::make('era_name')->label('Era')->required()->maxLength(180),
                Forms\Components\TextInput::make('book_name')->label('Book')->required()->maxLength(180),
                Forms\Components\TextInput::make('teach_order')->label('Teaching order')->numeric(),
                Forms\Components\TextInput::make('canon_note')->label('Canon note')->required()->maxLength(180),
                Forms\Components\Toggle::make('core')->label('Core for class'),
                Forms\Components\Textarea::make('summary')->label('Summary')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_name')->label('Event')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('era_name')->label('Era')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('book_name')->label('Book')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('teach_order')->label('Teaching order')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('canon_note')->label('Canon note')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('core')->label('Core for class')->boolean(),
                Tables\Columns\TextColumn::make('summary')->label('Summary')->limit(40)->toggleable(),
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
