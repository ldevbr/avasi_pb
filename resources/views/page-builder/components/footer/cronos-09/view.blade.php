<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 p-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['copyright'] && filled($data['copyright']))
                <p class="text-sm text-(--b-heading)">{{ $data['copyright'] }}</p>
                @endif
            </div>
            <div class="w-full lg:w-2/3 p-4">
                <ul class="flex items-center lg:justify-end flex-wrap gap-10">
                    <li>
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
                    </li>
                    @if ($elements['secondary_button'])
                    <li>
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link'])
                    </li>
                    @endif
                    @if ($elements['link'])
                    <li>
                        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link'])
                    </li>
                    @endif
                    @if ($elements['link_2'])
                    <li>
                        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link'])
                    </li>
                    @endif
                    @if ($elements['link_3'])
                    <li>
                        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn w-full'])
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
