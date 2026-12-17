<?php

namespace App\Filament\Resources\Jokes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class JokeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category')
                    ->required(),
                TextInput::make('type')
                    ->required(),
                Textarea::make('setup')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('delivery')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
