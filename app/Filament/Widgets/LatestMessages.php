<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\MessageResource;
use App\Models\Message;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestMessages extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest enquiries';

    public function table(Table $table): Table
    {
        return $table
            ->query(Message::query()->latest()->limit(5))
            ->paginated(false)
            ->columns(array_map(fn ($column) => $column->searchable(false)->sortable(false), MessageResource::summaryColumns()))
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Message $record) => MessageResource::getUrl('view', ['record' => $record])),
            ])
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('Messages sent from the website contact form will appear here.')
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
