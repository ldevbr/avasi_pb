<div class="p-8 md:p-24 overflow-x-clip">
    <div class="rounded-2xl px-8 md:px-24 relative">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="tracking-tight">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="w-full lg:w-1/2 p-4">
                @foreach ($data['questions'] as $item)
                <div class="rounded-2xl border border-(--b-text)/20 mb-2 py-5 px-6 cursor-pointer transition-all">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">{{ $item['question'] }}</p>
                        <div class="hidden w-6 h-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewbox="0 0 25 24" fill="none">
                                <path d="M20.3301 12H4.33008" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="w-6 h-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewbox="0 0 26 26" fill="none">
                                <path d="M13.1699 6.875V13.125M13.1699 13.125V19.375M13.1699 13.125H19.4199M13.1699 13.125L6.91992 13.125" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500">
                        <p class="tracking-tight text-(--b-text) max-w-xl mt-4">{{ $item['answer'] }}</p>
                    </div>
                </div>
                @endforeach
                <p class="tracking-tight font-medium">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <span>{{ $data['extra_text'] }}</span>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent) transition duration-200'])
                </p>
            </div>
        </div>
    </div>
</div>
