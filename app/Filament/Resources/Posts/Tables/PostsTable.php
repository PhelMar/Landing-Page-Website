<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('post_title')
                    ->label('Post Title')
                    ->searchable(),
                TextColumn::make('post_desc')
                    ->label('Post Description')
                    ->limit(15),
                TextColumn::make('published_at')
                    ->since()
                    ->dateTime(),
                ImageColumn::make('post_img')
                    ->label('Post Image Feature')
                    ->disk('public')
                    ->circular(false)
                    ->getStateUsing(function ($record) {
                        $filename = $record->post_img[0] ?? null;

                        if (!$filename) {
                            return null;
                        }

                        return asset('storage/post_folder/' . $filename);
                    })
                    ->height(60)
                    ->width(60),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
