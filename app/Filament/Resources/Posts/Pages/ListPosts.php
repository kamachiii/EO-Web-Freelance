<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Filament\Support\ListModalRecords;

class ListPosts extends ListModalRecords
{
    protected static string $resource = PostResource::class;
}
