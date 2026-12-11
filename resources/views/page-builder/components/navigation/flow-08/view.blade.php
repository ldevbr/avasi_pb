<div class="overflow-hidden overflow-x-clip">
        <div>
            <nav class="mx-4">
                <div class="container mx-auto px-4">
                    <div class="relative flex items-center justify-between">
                        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
                        @else
                        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                        @endif
                        @if ($elements['menu'])
                        <ul class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden md:flex">
                            @foreach ($pb->menu($data['menu']) as $link)
                            @continue (! $link['show_desktop'])
                            <li class="mr-4 lg:mr-8"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-background) hover:text-(--b-accent) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                            @endforeach
                            </ul>
                        @endif
                        <div class="flex items-center justify-end">
                            <div class="hidden md:block">
                                <div class="hidden md:block">
                                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex py-2.5 px-4 mr-4 items-center justify-center text-sm font-medium border'])
                                    @if ($elements['secondary_button'])
                                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-flex py-2.5 px-4 items-center justify-center text-sm font-medium border'])
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
