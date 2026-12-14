<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\Pages;
use App\Models\Message;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationGroup = 'Inbox';

    protected static ?string $navigationLabel = 'Enquiries';

    protected static ?string $modelLabel = 'Enquiry';

    protected static ?string $pluralModelLabel = 'Enquiries';

    protected static ?int $navigationSort = 1;

    public const STATUSES = [
        'pending' => 'New',
        'onboarded' => 'Onboarded',
        'rejected' => 'Closed',
    ];

    public const STATUS_COLORS = [
        'pending' => 'warning',
        'onboarded' => 'success',
        'rejected' => 'gray',
    ];

    public static function getNavigationBadge(): ?string
    {
        $pending = static::getModel()::where('status', 'pending')->count();

        return $pending ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'New enquiries';
    }

    public static function canCreate(): bool
    {
        return false; // enquiries come from the website contact form
    }

    /** Columns shared by the enquiries table and the dashboard widget. */
    public static function summaryColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->weight('semibold')
                ->description(fn (Message $record) => $record->phone)
                ->searchable(['name', 'phone']),
            Tables\Columns\TextColumn::make('service')
                ->badge()
                ->color('primary')
                ->placeholder('—'),
            Tables\Columns\TextColumn::make('message')
                ->limit(60)
                ->wrap()
                ->color('gray')
                ->searchable(),
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->formatStateUsing(fn (string $state) => self::STATUSES[$state] ?? ucfirst($state))
                ->color(fn (string $state) => self::STATUS_COLORS[$state] ?? 'gray'),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Received')
                ->since()
                ->dateTimeTooltip('d M Y, h:i A')
                ->sortable(),
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Message')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->schema([
                    Infolists\Components\TextEntry::make('service')
                        ->badge()
                        ->color('primary')
                        ->placeholder('Not specified'),
                    Infolists\Components\TextEntry::make('message')
                        ->hiddenLabel()
                        ->prose()
                        ->formatStateUsing(fn (?string $state) => nl2br(e((string) $state)))
                        ->html(),
                ])
                ->columnSpan(2),
            Infolists\Components\Section::make('Contact details')
                ->icon('heroicon-o-user')
                ->schema([
                    Infolists\Components\TextEntry::make('name')->weight('semibold'),
                    Infolists\Components\TextEntry::make('phone')
                        ->icon('heroicon-m-phone')
                        ->copyable()
                        ->url(fn (Message $record) => 'tel:' . preg_replace('/[^0-9+]/', '', $record->phone)),
                    Infolists\Components\TextEntry::make('address')->icon('heroicon-m-map-pin'),
                    Infolists\Components\TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => self::STATUSES[$state] ?? ucfirst($state))
                        ->color(fn (string $state) => self::STATUS_COLORS[$state] ?? 'gray'),
                    Infolists\Components\TextEntry::make('created_at')
                        ->label('Received')
                        ->dateTime('d M Y, h:i A'),
                ])
                ->columnSpan(1),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(static::summaryColumns())
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(self::STATUSES),
                Tables\Filters\SelectFilter::make('service')
                    ->options(fn () => Message::query()->whereNotNull('service')->distinct()->orderBy('service')->pluck('service', 'service')->all()),
            ])
            ->recordUrl(fn (Message $record) => static::getUrl('view', ['record' => $record]))
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    ...static::statusActions(Tables\Actions\Action::class),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('markOnboarded')
                        ->label('Mark as onboarded')
                        ->icon('heroicon-m-check-badge')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'onboarded']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('markClosed')
                        ->label('Mark as closed')
                        ->icon('heroicon-m-archive-box')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'rejected']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('Messages sent from the website contact form will appear here.')
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * "Mark as …" actions for each status other than the current one.
     *
     * @param  class-string<\Filament\Tables\Actions\Action|\Filament\Actions\Action>  $actionClass
     */
    public static function statusActions(string $actionClass): array
    {
        $icons = ['pending' => 'heroicon-m-arrow-uturn-left', 'onboarded' => 'heroicon-m-check-badge', 'rejected' => 'heroicon-m-archive-box'];

        return collect(self::STATUSES)
            ->map(fn (string $label, string $status) => $actionClass::make('mark_' . $status)
                ->label('Mark as ' . strtolower($label))
                ->icon($icons[$status])
                ->color(self::STATUS_COLORS[$status])
                ->hidden(fn (Message $record) => $record->status === $status)
                ->action(function (Message $record) use ($status, $label) {
                    $record->update(['status' => $status]);
                    Notification::make()->title('Marked as ' . strtolower($label))->success()->send();
                }))
            ->values()
            ->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMessages::route('/'),
            'view' => Pages\ViewMessage::route('/{record}'),
        ];
    }
}
