<?php

namespace App\Filament\Resources\Jokes\Pages;

use App\Filament\Resources\Jokes\JokeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJoke extends CreateRecord
{
    protected static string $resource = JokeResource::class;
}
