<?php

namespace App\Filament\Resources\BookCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('name')
                ->label('Category Name')
                ->required()
                ->maxLength(255),
            ]);
    }
}
