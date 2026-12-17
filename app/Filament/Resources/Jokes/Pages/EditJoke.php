<?php

namespace App\Filament\Resources\Jokes\Pages;

use App\Filament\Resources\Jokes\JokeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJoke extends EditRecord
{
    protected static string $resource = JokeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
