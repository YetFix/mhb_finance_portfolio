<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Website';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    Forms\Components\Section::make('Service details')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('tagline')
                                ->maxLength(255)
                                ->placeholder('e.g. Navigate taxation with confidence.')
                                ->helperText('One short sentence shown under the title.'),
                            Forms\Components\Textarea::make('features')
                                ->label("What's included")
                                ->required()
                                ->rows(8)
                                ->helperText('One item per line. Cards show the first 3; the service page shows all.'),
                            Forms\Components\TextInput::make('focus')
                                ->maxLength(255)
                                ->placeholder('e.g. Our focus: Accurate records • Timely reporting • Better decisions'),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Forms\Components\Group::make([
                    Forms\Components\Section::make('Page settings')
                        ->schema([
                            Forms\Components\TextInput::make('slug')
                                ->label('Web address')
                                ->prefix('/services/')
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->alphaDash()
                                ->helperText('Leave empty to generate it from the title.'),
                            Forms\Components\TextInput::make('position')
                                ->label('Display order')
                                ->numeric()
                                ->minValue(0)
                                ->default(0)
                                ->helperText('Lower numbers appear first. You can also drag rows in the list.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position')
                    ->label('#')
                    ->width('3rem')
                    ->color('gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->weight('semibold')
                    ->description(fn (Service $record) => Str::limit($record->tagline, 70))
                    ->searchable(),
                Tables\Columns\TextColumn::make('features')
                    ->label('Items')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state) => count(array_filter(array_map('trim', preg_split('/\R/', (string) $state)))) . ' items'),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->paginated(false)
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('View on site')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->iconButton()
                    ->url(fn (Service $record) => route('services.show', $record), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
