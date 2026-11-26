<?php

declare(strict_types=1);

namespace DataHealth\Filament\Support;

use DataHealth\Contracts\CanExplain;
use DataHealth\Contracts\CanResolve;
use DataHealth\Contracts\CanVerify;
use DataHealth\Enums\RecordStatus;
use DataHealth\Models\FindingRecord;
use Throwable;

final class FindingRecordAction
{
    public static function canExplain(FindingRecord $record): bool
    {
        try {
            return $record->getFinding() instanceof CanExplain;
        } catch (Throwable) {
            return false;
        }
    }

    public static function canVerify(FindingRecord $record): bool
    {
        try {
            return $record->getFinding() instanceof CanVerify;
        } catch (Throwable) {
            return false;
        }
    }

    public static function canResolve(FindingRecord $record): bool
    {
        try {
            return $record->getFinding() instanceof CanResolve;
        } catch (Throwable) {
            return false;
        }
    }

    public static function methodDescription(FindingRecord $record, string $method, string $fallback): string
    {
        try {
            return $record->getFinding()::getMethodDescription($method) ?? $fallback;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public static function description(FindingRecord $record): ?string
    {
        try {
            return $record->getFinding()::getDescription();
        } catch (Throwable) {
            return null;
        }
    }

    public static function markAsResolved(FindingRecord $record): void
    {
        self::setStatus($record, RecordStatus::Resolved);
    }

    /** @return array{expected: string, actual: array<string, mixed>, still_applies: bool, observed_at: string}|null */
    public static function explanation(FindingRecord $record): ?array
    {
        try {
            $finding = $record->getFinding();

            if (! $finding instanceof CanExplain) {
                return null;
            }

            $explanation = $finding->explain();
            json_encode($explanation, JSON_THROW_ON_ERROR);

            return $explanation;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public static function ignore(FindingRecord $record): void
    {
        self::setStatus($record, RecordStatus::Ignored);
    }

    public static function reopen(FindingRecord $record): void
    {
        self::setStatus($record, RecordStatus::Active);
    }

    private static function setStatus(FindingRecord $record, RecordStatus $status): void
    {
        $record->status = $status;

        if ($record->exists) {
            $record->save();
        }
    }
}
