<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    public static $navigationOrder = 4;

    // count for navigation models
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('icon')
                    ->image()
                    ->required()
                    ->disk('public')
                    ->directory('services')
                    ->visibility('public')
                    ->openable()
                    ->maxSize(1024)
                    ->hint('Max file size: 1024 KB (1 MB)')
                    ->hintAction(
                        Forms\Components\Actions\Action::make('generateRandomIcon')
                            ->label('Generate Random Icon')
                            ->icon('heroicon-m-sparkles')
                            ->action(function (Set $set) {
                                $presetIcons = collect(File::files(public_path('frontend/assets/img/services')))
                                    ->filter(fn ($file) => $file->getExtension() === 'svg')
                                    ->values();

                                $chosen = $presetIcons->random();
                                $path = 'services/' . Str::uuid() . '.svg';

                                Storage::disk('public')->put($path, File::get($chosen->getPathname()));

                                $set('icon', [(string) Str::uuid() => $path]);
                            }),
                    ),
                Forms\Components\Textarea::make('features')
                    ->required()
                    ->rows(4)
                    ->helperText('One feature per line, e.g. Bookkeeping')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('icon'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
