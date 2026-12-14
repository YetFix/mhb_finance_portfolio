<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CareerResource\Pages;
use App\Models\Career;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class CareerResource extends Resource
{
    protected static ?string $model = Career::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Careers';

    protected static ?string $modelLabel = 'Job post';

    protected static ?string $pluralModelLabel = 'Job posts';

    protected static ?int $navigationSort = 7;

    public static function getNavigationBadge(): ?string
    {
        $open = static::openQuery(static::getModel()::query())->count();

        return $open ? (string) $open : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Open positions';
    }

    public static function isOpen(Career $career): bool
    {
        return ! $career->deadline || ! $career->deadline->endOfDay()->isPast();
    }

    public static function openQuery(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Job title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('deadline')
                    ->label('Application deadline')
                    ->native(false)
                    ->displayFormat('d M Y')
                    ->helperText('After this date the job shows as "Closed". Leave empty to keep it open.'),
                Forms\Components\FileUpload::make('circular')
                    ->label('Job circular (PDF)')
                    ->required()
                    ->disk('public')
                    ->directory('careers')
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
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->state(fn (Career $record) => static::isOpen($record) ? 'Open' : 'Closed')
                    ->badge()
                    ->color(fn (string $state) => $state === 'Open' ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('deadline')
                    ->date('d M Y')
                    ->placeholder('No deadline')
                    ->sortable(),
            ])
            ->defaultSort('deadline', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('open')
                    ->label('Status')
                    ->trueLabel('Open')
                    ->falseLabel('Closed')
                    ->queries(
                        true: fn (Builder $query) => static::openQuery($query),
                        false: fn (Builder $query) => $query->whereDate('deadline', '<', today()),
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Open circular')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->iconButton()
                    ->url(fn (Career $record) => $record->circular ? Storage::disk('public')->url($record->circular) : null, shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No job posts yet')
            ->emptyStateIcon('heroicon-o-briefcase');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCareers::route('/'),
            'create' => Pages\CreateCareer::route('/create'),
            'edit' => Pages\EditCareer::route('/{record}/edit'),
        ];
    }
}
