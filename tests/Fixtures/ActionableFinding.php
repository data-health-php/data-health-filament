<?php

declare(strict_types=1);

namespace DataHealth\Filament\Tests\Fixtures;

use DataHealth\Attributes\Description;
use DataHealth\Contracts\CanExplain;
use DataHealth\Contracts\CanResolve;
use DataHealth\Contracts\CanVerify;
use DataHealth\Finding;

#[Description('Description from the finding class.')]
class ActionableFinding extends Finding implements CanExplain, CanResolve, CanVerify
{
    public function explain(): array
    {
        if (($this->context['explanation_fails'] ?? false) === true) {
            throw new \RuntimeException('Private database error');
        }

        return [
            'expected' => 'The model should be correct.',
            'actual' => ['name' => $this->model->getAttribute('name')],
            'still_applies' => true,
            'observed_at' => now()->toIso8601String(),
        ];
    }

    #[Description('Resolve description from the finding.')]
    public function resolve(): bool
    {
        return true;
    }

    #[Description('Verify description from the finding.')]
    public function verify(): bool
    {
        return true;
    }
}
