<?php

declare(strict_types=1);

use DataHealth\Enums\RecordStatus;
use DataHealth\Filament\Tests\Fixtures\ActionableFinding;
use DataHealth\Filament\Tests\Fixtures\ExplanationView;
use DataHealth\Filament\Tests\Fixtures\Models\TestModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

beforeEach(function () {
    foreach (glob(dirname(__DIR__, 2).'/vendor/data-health/data-health/database/migrations/*.php') as $migration) {
        (require $migration)->up();
    }
    Schema::create('test_models', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
    config()->set('data-health.directories', [
        '../../../../tests/Fixtures' => 'DataHealth\\Filament\\Tests\\Fixtures',
    ]);
});

it('renders current explanations as escaped text without changing records', function () {
    $model = TestModel::create(['name' => '<script>alert(1)</script>']);
    $record = ActionableFinding::found($model);

    Livewire::test(ExplanationView::class, ['record' => $record])
        ->assertOk()
        ->assertSee('Expected state')
        ->assertSee('The model should be correct.')
        ->assertSee('Observed values')
        ->assertSee('Problem still applies')
        ->assertSee('Observed at')
        ->assertDontSeeHtml('<script>alert(1)</script>');

    expect($record->refresh()->status)->toBe(RecordStatus::Active)
        ->and($model->refresh()->name)->toBe('<script>alert(1)</script>');
});

it('keeps the detail view usable when an explanation fails', function () {
    $record = ActionableFinding::found(TestModel::create(['name' => 'Example']), ['explanation_fails' => true]);

    Livewire::test(ExplanationView::class, ['record' => $record])
        ->assertOk()
        ->assertSee('No current explanation is available')
        ->assertDontSee('Private database error');
});

it('opens explanations from a standalone findings table', function () {
    $record = ActionableFinding::found(TestModel::create(['name' => 'Observed']));

    Livewire::test('data-health-filament::finding-records-table')
        ->assertTableActionVisible('explain', $record)
        ->mountTableAction('explain', $record)
        ->assertMountedActionModalSee(['The model should be correct.', 'Observed']);

    expect($record->refresh()->status)->toBe(RecordStatus::Active);
});
