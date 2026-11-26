@php($explanation = isset($getState) ? $getState() : $explanation)

@if ($explanation === null)
    <p>No current explanation is available for this finding.</p>
@else
    <dl class="space-y-4">
        <div>
            <dt class="font-medium">Expected state</dt>
            <dd>{{ $explanation['expected'] }}</dd>
        </div>
        <div>
            <dt class="font-medium">Observed values</dt>
            <dd><pre class="whitespace-pre-wrap break-words">{{ json_encode($explanation['actual'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) }}</pre></dd>
        </div>
        <div>
            <dt class="font-medium">Problem still applies</dt>
            <dd>{{ $explanation['still_applies'] ? 'Yes' : 'No' }}</dd>
        </div>
        <div>
            <dt class="font-medium">Observed at</dt>
            <dd>{{ $explanation['observed_at'] }}</dd>
        </div>
    </dl>
    <p class="mt-4">This observation does not change the finding status.</p>
@endif
