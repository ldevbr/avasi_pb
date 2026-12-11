<div class="section overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-6 lg:mb-0">
                <div class="text-center">
                    <h2 class="text-(--b-accent) font-heading text-6xl font-bold mb-4">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-6 lg:mb-0">
                <div class="text-center">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="text-(--b-accent) font-heading text-6xl font-bold mb-4">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-6 lg:mb-0">
                <div class="text-center">
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="text-(--b-accent) font-heading text-6xl font-bold mb-4">{{ $data['extra_text_3'] }}</h2>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="text-center">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h2 class="text-(--b-accent) font-heading text-6xl font-bold mb-4">{{ $data['extra_text_5'] }}</h2>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
