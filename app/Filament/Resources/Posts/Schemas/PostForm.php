<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('post_title')
                    ->label('Post Title')
                    ->maxLength(255)
                    ->string(),
                Textarea::make('post_desc')
                    ->label('Post Description')
                    ->rows(5),
                Select::make('category_post_id')
                    ->label('Category Post Type')
                    ->relationship('category_post', 'category_post_name')
                    ->required(),
                FileUpload::make('post_img')
                    ->label('Upload Image')
                    ->multiple()
                    ->maxFiles(10)
                    ->maxSize(10140)
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('post_folder')
                    ->required()
                    ->default(function ($record) {
                        if (!$record || empty($record->post_img)) {
                            return [];
                        }

                        return collect($record->post_img)
                            ->map(fn($filename) => 'post_folder/' . $filename)
                            ->toArray();
                    })
                    ->dehydrateStateUsing(
                        fn($state) => collect($state)
                            ->map(fn($file) => is_string($file) ? basename($file) : $file)
                            ->toArray()
                    )
            ]);
    }
}
