<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center gap-8">
                    <div class="bg-(--b-accent) rounded-xs w-2 h-32"></div>
                    <div>
                        @if ($elements['badge'] && filled($data['badge']))
                        <p class="text-(--b-heading) text-xl font-medium mb-6">{{ $data['badge'] }}</p>
                        @endif
                        <h2 class="font-heading text-(--b-heading) text-4xl md:text-6xl font-semibold">{{ $data['title'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center gap-8">
                    <div class="bg-(--b-heading)/20 rounded-xs w-2 h-32"></div>
                    <div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="text-(--b-heading) text-xl font-medium mb-6">{{ $data['subtitle'] }}</p>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="font-heading text-(--b-heading) text-4xl md:text-6xl font-semibold">{{ $data['extra_text'] }}</h2>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
