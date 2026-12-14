<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center gap-8">
                    <div class="pb-card bg-(--b-accent) w-2 h-32"></div>
                    <div>
                        @if ($elements['badge'] && filled($data['badge']))
                        <p class="pb-eyebrow text-(--b-heading) mb-6">{{ $data['badge'] }}</p>
                        @endif
                        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center gap-8">
                    <div class="pb-card bg-(--b-heading)/20 w-2 h-32"></div>
                    <div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="pb-lead text-(--b-heading) mb-6">{{ $data['subtitle'] }}</p>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
