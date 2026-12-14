<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Gallery';

    protected static ?string $modelLabel = 'Photo';

    protected static ?string $pluralModelLabel = 'Gallery';

    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\FileUpload::make('image')
                    ->optimizedImage(1600)
                    ->required()
                    ->disk('public')
                    ->directory('gallery')
                    ->visibility('public')
                    ->openable()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['4:3'])
                    ->helperText('Shown cropped to 4:3. Up to 10 MB; resized and compressed automatically.'),
                Forms\Components\TextInput::make('title')
                    ->label('Caption')
                    ->maxLength(255)
                    ->helperText('Optional. Shown when visitors hover over the photo.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->contentGrid(['md' => 3, 'xl' => 4])
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\ImageColumn::make('image')
                        ->disk('public')
                        ->height('auto')
                        ->width('100%')
                        ->extraImgAttributes(['class' => 'mhb-grid-img']),
                    Tables\Columns\TextColumn::make('title')
                        ->placeholder('No caption')
                        ->weight('semibold')
                        ->searchable(),
                ])->space(2),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([12, 24, 48])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No photos yet')
            ->emptyStateIcon('heroicon-o-photo');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
