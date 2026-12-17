<?php

namespace App\Filament\Resources\Jokes\Pages;

use App\Filament\Resources\Jokes\JokeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJokes extends ListRecords
{
    protected static string $resource = JokeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
