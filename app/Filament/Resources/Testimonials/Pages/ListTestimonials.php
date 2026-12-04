<?php

namespace App\Filament\Resources\Testimonials\Pages;

use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Filament\Support\ListModalRecords;

class ListTestimonials extends ListModalRecords
{
    protected static string $resource = TestimonialResource::class;
}
