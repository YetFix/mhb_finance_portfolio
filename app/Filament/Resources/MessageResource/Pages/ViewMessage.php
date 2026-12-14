<?php

namespace App\Filament\Resources\MessageResource\Pages;

use App\Filament\Resources\MessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    public function getTitle(): string
    {
        return 'Enquiry from ' . $this->getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            ...MessageResource::statusActions(Actions\Action::class),
            Actions\DeleteAction::make(),
        ];
    }
}
