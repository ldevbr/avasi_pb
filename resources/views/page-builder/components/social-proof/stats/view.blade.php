<div class="pb-container">
    @include('page-builder.partials.heading')
    @if ($elements['stats'])
        <dl class="mt-12 flex flex-wrap justify-center gap-x-16 gap-y-10 text-center">
            @foreach ($data['stats'] as $stat)
                <div class="min-w-36">
                    <dt class="sr-only">{{ $stat['label'] }}</dt>
                    <dd class="pb-stat text-(--b-accent)">{{ $stat['value'] }}</dd>
                    <dd class="mt-2">{{ $stat['label'] }}</dd>
                </div>
            @endforeach
        </dl>
    @endif
</div>
