<?php

namespace App\Filament\Resources\CategoryPosts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category_post_name')
                    ->label('Category Post Name')
                    ->required()
                    ->maxLength(150),
            ]);
    }
}
