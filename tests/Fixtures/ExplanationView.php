<?php

declare(strict_types=1);

namespace DataHealth\Filament\Tests\Fixtures;

use DataHealth\Filament\Resources\FindingRecords\Schemas\FindingRecordInfolist;
use DataHealth\Models\FindingRecord;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class ExplanationView extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public FindingRecord $record;

    public function infolist(Schema $schema): Schema
    {
        return FindingRecordInfolist::configure($schema->record($this->record));
    }

    public function render(): string
    {
        return '<div>{{ $this->infolist }}</div>';
    }
}
