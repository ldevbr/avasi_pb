<div class="relative overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4 ml-auto">
                <div class="max-w-md lg:ml-auto">
                    <h1 class="font-heading font-bold text-4xl mb-4 max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) mb-6">{{ $data['subtitle'] }}</p>
                    @endif
                    @foreach ($data['benefits'] as $item)
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-12 h-12 flex items-center justify-center rounded-full bg-(--b-accent)/10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M7 20H20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M4 20V17L17 4L20 7L7 20H4Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M17 10L14 7" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <h2 class="text-xl text-(--b-heading)">{{ $item['title'] }}</h2>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
