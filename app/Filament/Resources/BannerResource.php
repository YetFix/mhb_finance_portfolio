<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Popup banner';

    protected static ?string $modelLabel = 'Popup banner';

    protected static ?string $pluralModelLabel = 'Popup banners';

    protected static ?int $navigationSort = 8;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->exists() ? 'On' : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\FileUpload::make('image')
                    ->label('Banner image')
                    ->optimizedImage(1600)
                    ->rules(['dimensions:min_width=600,min_height=400'])
                    ->validationMessages(['dimensions' => 'This image is too small and would look blurry. Use at least 600 × 400 px (best: 1080 × 1080 px).'])
                    ->required()
                    ->disk('public')
                    ->directory('banners')
                    ->visibility('public')
                    ->openable()
                    ->imageEditor()
                    ->imageEditorAspectRatios([null, '1:1', '16:9', '4:5'])
                    ->helperText('Best size: 1080 × 1080 px (square). Landscape 1600 × 900 and portrait 1080 × 1350 also work. The whole image is always shown, never cropped.'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Show on website')
                    ->default(true)
                    ->helperText('Pops up on the home page, once per visit. Only one banner can be on: turning this on turns the others off.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->height(96)
                    ->extraImgAttributes(['style' => 'border-radius: 8px; object-fit: contain;']),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Show on website'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No popup banners yet')
            ->emptyStateDescription('Add one for a holiday greeting, an offer or an announcement.')
            ->emptyStateIcon('heroicon-o-megaphone');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
