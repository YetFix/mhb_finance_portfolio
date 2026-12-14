<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Company';

    protected static ?string $navigationLabel = 'Head office';

    protected static ?string $modelLabel = 'Head office';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return Contact::count() === 0;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Contact details')
                ->description('Shown on the Contact page and in the website contact panel.')
                ->schema([
                    Forms\Components\TextInput::make('address')
                        ->required()
                        ->maxLength(255)
                        ->prefixIcon('heroicon-m-map-pin')
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->prefixIcon('heroicon-m-envelope'),
                    Forms\Components\TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(255)
                        ->prefixIcon('heroicon-m-phone'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('address')->icon('heroicon-m-map-pin')->wrap(),
                Tables\Columns\TextColumn::make('email')->icon('heroicon-m-envelope')->copyable(),
                Tables\Columns\TextColumn::make('phone')->icon('heroicon-m-phone')->copyable(),
            ])
            ->paginated(false)
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
