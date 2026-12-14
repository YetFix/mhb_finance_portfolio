<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Blog';

    protected static ?string $modelLabel = 'Blog post';

    protected static ?string $pluralModelLabel = 'Blog posts';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    /** Known categories plus any older value already used by a post. */
    public static function categoryOptions(): array
    {
        $used = News::query()->whereNotNull('category')->distinct()->pluck('category')
            ->mapWithKeys(fn ($c) => [$c => ucfirst($c)])->all();

        return config('company.blog_categories') + $used;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Article')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->placeholder('e.g. Five VAT changes in this year\'s budget')
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('description')
                            ->label('Content')
                            ->required()
                            ->disableToolbarButtons(['attachFiles', 'codeBlock'])
                            ->placeholder('Write the article…'),
                    ])
                    ->columnSpan(['lg' => 2]),
                Forms\Components\Section::make('Publishing')
                    ->schema([
                        Forms\Components\TextInput::make('slug')
                            ->label('Web address')
                            ->prefix('/blogs/')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->alphaDash()
                            ->helperText('Leave empty to generate it from the title.'),
                        Forms\Components\Select::make('category')
                            ->required()
                            ->options(fn () => static::categoryOptions())
                            ->searchable()
                            ->native(false),
                        Forms\Components\FileUpload::make('image')
                            ->label('Cover image')
                            ->disk('public')
                            ->directory('news')
                            ->visibility('public')
                            ->optimizedImage(1600)
                            ->imageEditor()
                            ->imageEditorAspectRatios(['16:9', '4:3'])
                            ->required()
                            ->helperText('Landscape works best. Up to 10 MB; resized and compressed automatically.'),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->disk('public')
                    ->width(72)
                    ->height(48)
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                Tables\Columns\TextColumn::make('title')
                    ->weight('semibold')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => config('company.blog_categories')[$state] ?? ucfirst((string) $state)),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Published')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options(fn () => static::categoryOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('View on site')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->iconButton()
                    ->url(fn (News $record) => route('blogs.show', $record), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No blog posts yet')
            ->emptyStateDescription('Share tax, VAT and compliance updates with your clients.')
            ->emptyStateIcon('heroicon-o-newspaper');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
