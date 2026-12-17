<?php

namespace App\Filament\Resources\Jokes;

use App\Filament\Resources\Jokes\Pages\CreateJoke;
use App\Filament\Resources\Jokes\Pages\EditJoke;
use App\Filament\Resources\Jokes\Pages\ListJokes;
use App\Filament\Resources\Jokes\Schemas\JokeForm;
use App\Filament\Resources\Jokes\Tables\JokesTable;
use App\Models\Joke;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JokeResource extends Resource
{
    protected static ?string $model = Joke::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'setup';

    public static function form(Schema $schema): Schema
    {
        return JokeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JokesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJokes::route('/'),
            'create' => CreateJoke::route('/create'),
            'edit' => EditJoke::route('/{record}/edit'),
        ];
    }
}
