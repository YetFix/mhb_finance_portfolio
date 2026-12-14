<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutResource\Pages;
use App\Models\About;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutResource extends Resource
{
    protected static ?string $model = About::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'About section';

    protected static ?string $modelLabel = 'About section';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return About::count() === 0;
    }

    public static function form(Form $form): Form
    {
        $image = fn (string $name, string $label, string $help) => Forms\Components\FileUpload::make($name)
            ->label($label)
            ->required()
            ->disk('public')
            ->directory('about')
            ->visibility('public')
            ->openable()
            ->optimizedImage(1400)
            ->helperText(trim($help . ' Up to 10 MB; resized and compressed automatically.'));

        return $form
            ->schema([
                Forms\Components\Section::make('Introduction')
                    ->description('The large statement at the top of the About section, on the home and About pages.')
                    ->schema([
                        Forms\Components\Textarea::make('heading')
                            ->hiddenLabel()
                            ->required()
                            ->rows(3),
                    ]),
                Forms\Components\Section::make('Objective & promise')
                    ->description('The two cards under the introduction.')
                    ->schema([
                        Forms\Components\Textarea::make('mission')
                            ->label('Our objective')
                            ->required()
                            ->rows(3),
                        Forms\Components\Textarea::make('vision')
                            ->label('Our promise')
                            ->required()
                            ->rows(3),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Commitment card')
                    ->schema([
                        Forms\Components\TextInput::make('feature_title')
                            ->label('Card title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('features')
                            ->label('List')
                            ->required()
                            ->rows(6)
                            ->helperText('One item per line.'),
                        $image('feature_image', 'Card image', ''),
                    ])
                    ->columnSpan(['lg' => 1]),
                Forms\Components\Section::make('Motto card')
                    ->description('The dark card beside the commitments.')
                    ->schema([
                        Forms\Components\TextInput::make('side_heading')
                            ->label('Motto')
                            ->required()
                            ->maxLength(255),
                        $image('side_image', 'Card image', 'A team or office photo works best.'),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('heading')
                    ->label('Introduction')
                    ->limit(90)
                    ->wrap(),
                Tables\Columns\ImageColumn::make('feature_image')->disk('public')->label('Images')->size(48),
                Tables\Columns\ImageColumn::make('side_image')->disk('public')->label('')->size(48),
                Tables\Columns\TextColumn::make('updated_at')->label('Last edited')->since(),
            ])
            ->paginated(false)
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbouts::route('/'),
            'create' => Pages\CreateAbout::route('/create'),
            'edit' => Pages\EditAbout::route('/{record}/edit'),
        ];
    }
}
