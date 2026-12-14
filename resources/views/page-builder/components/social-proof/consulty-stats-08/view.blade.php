<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-center mb-16">{{ $data['subtitle'] }}</p>
        @endif
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                <h2 class="pb-stat text-center mb-3 text-(--b-heading)">{{ $item['value'] }}</h2>
                <p class="text-center">{{ $item['label'] }}</p>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
