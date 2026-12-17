@php($count = count($data['stats']))
<div class="pb-container">
    @include('page-builder.partials.heading')
    @if ($elements['stats'])
        <dl @class([
            'mt-12 grid gap-6',
            'sm:grid-cols-2' => $count === 2 || $count === 4,
            'sm:grid-cols-3' => $count === 3 || $count >= 5,
        ])>
            @foreach ($data['stats'] as $stat)
                <div class="pb-card bg-(--b-surface) p-8">
                    <dt class="sr-only">{{ $stat['label'] }}</dt>
                    <dd class="pb-stat">{{ $stat['value'] }}</dd>
                    <dd class="mt-3 border-t border-(--b-text)/10 pt-3">{{ $stat['label'] }}</dd>
                </div>
            @endforeach
        </dl>
    @endif
</div>
