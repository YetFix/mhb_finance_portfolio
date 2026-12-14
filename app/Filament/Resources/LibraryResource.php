<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LibraryResource\Pages;
use App\Models\Library;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class LibraryResource extends Resource
{
    protected static ?string $model = Library::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Library';

    protected static ?string $modelLabel = 'Document';

    protected static ?string $pluralModelLabel = 'Library';

    protected static ?int $navigationSort = 6;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    /** Configured categories plus any already in use. */
    public static function categoryOptions(): array
    {
        return collect(config('company.library_categories'))
            ->merge(Library::query()->whereNotNull('category')->distinct()->pluck('category'))
            ->unique()
            ->mapWithKeys(fn ($c) => [$c => $c])
            ->all();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\Select::make('category')
                    ->required()
                    ->options(fn () => static::categoryOptions())
                    ->native(false),
                Forms\Components\FileUpload::make('file')
                    ->label('PDF')
                    ->required()
                    ->disk('public')
                    ->directory('library')
                    ->visibility('public')
                    ->openable()
                    ->downloadable()
                    ->optimizedPdf(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->weight('semibold')
                    ->icon('heroicon-o-document-text')
                    ->iconColor('primary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->defaultGroup('category')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options(fn () => static::categoryOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Open PDF')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->iconButton()
                    ->url(fn (Library $record) => $record->file ? Storage::disk('public')->url($record->file) : null, shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No documents yet')
            ->emptyStateDescription('Upload acts, rules, forms and guides for visitors to download.')
            ->emptyStateIcon('heroicon-o-book-open');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLibraries::route('/'),
            'create' => Pages\CreateLibrary::route('/create'),
            'edit' => Pages\EditLibrary::route('/{record}/edit'),
        ];
    }
}
