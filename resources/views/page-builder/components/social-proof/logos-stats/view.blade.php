<div class="pb-container">
    <div class="grid items-center gap-12 md:grid-cols-[3fr_2fr]">
        <div>
            @if ($elements['title'] && filled($data['title']))
                <p class="text-sm font-semibold tracking-wide text-(--b-heading) uppercase">{{ $data['title'] }}</p>
            @endif
            @if ($elements['logos'])
                @include('page-builder.partials.logos', ['logos' => $data['logos'], 'class' => 'mt-6 flex flex-wrap items-center gap-x-10 gap-y-6'])
            @endif
        </div>
        @if ($elements['stats'])
            <dl class="grid grid-cols-2 gap-8 border-(--b-text)/10 md:border-s md:ps-12">
                @foreach ($data['stats'] as $stat)
                    <div>
                        <dt class="sr-only">{{ $stat['label'] }}</dt>
                        <dd class="pb-stat text-(--b-heading)">{{ $stat['value'] }}</dd>
                        <dd class="mt-1 text-sm">{{ $stat['label'] }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</div>
