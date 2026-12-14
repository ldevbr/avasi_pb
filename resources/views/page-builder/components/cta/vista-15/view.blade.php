<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="rounded-3xl w-full px-7 md:px-14 from-(--b-background) via-(--b-accent) to-(--b-accent) relative h-96">
            <div class="relative z-50 flex flex-col justify-center items-start h-full">
                <h1 class="pb-title text-(--b-heading) mb-10 max-w-md md:max-w-xl">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                    <div class="relative z-50 flex items-center py-3 px-5 bg-(--b-heading) group-hover:bg-(--b-heading) group-focus:bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                        <p class="pb-lead text-(--b-accent) group-hover:text-(--b-accent) group-focus:text-(--b-accent)">{{ $data['subtitle'] }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
