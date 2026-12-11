<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="bg-(--b-accent) rounded-3xl p-8 relative overflow-hidden">
                <div class="w-full lg:w-2/3 ml-auto">
                    @if ($elements['badge'] && filled($data['badge']))
                    <p class="flex flex-wrap items-center gap-4 text-(--b-heading) mb-16">{{ $data['badge'] }}</p>
                    @endif
                    <div class="flex flex-wrap -m-4">
                        <div class="w-full lg:w-1/3 p-4">
                            <div class="bg-(--b-heading)/20 p-9 rounded-tl-xl lg:rounded-bl-xl rounded-tr-xl lg:rounded-tr-none">
                                <h2 class="font-heading text-center text-(--b-background)/50 text-5xl font-medium mb-2">{{ $data['title'] }}</h2>
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <p class="text-(--b-background)/50 text-center">{{ $data['subtitle'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="w-full lg:w-1/3 p-4">
                            <div class="bg-(--b-heading)/10 p-9">
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <h2 class="font-heading text-center text-(--b-background)/50 text-5xl font-medium mb-2">{{ $data['extra_text'] }}</h2>
                                @endif
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <p class="text-(--b-background)/50 text-center">{{ $data['extra_text_2'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="w-full lg:w-1/3 p-4">
                            <div class="bg-(--b-heading)/5 p-9 lg:rounded-tr-xl rounded-br-xl rounded-bl-xl lg:rounded-bl-none">
                                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                <h2 class="font-heading text-center text-(--b-background)/50 text-5xl font-medium mb-2">{{ $data['extra_text_3'] }}</h2>
                                @endif
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <p class="text-(--b-background)/50 text-center">{{ $data['extra_text_4'] }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
