<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="mb-2 inline-block text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h4 class="font-heading text-6xl text-(--b-heading)">{{ $data['title'] }}</h4>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-36 text-lg text-(--b-text) font-semibold">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-6">
            <div class="w-full md:w-1/2 p-6">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="mb-2 inline-block text-lg font-semibold text-(--b-accent)">{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <h4 class="font-heading text-6xl text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <p class="text-lg text-(--b-text) font-semibold">{{ $data['extra_text_3'] }}</p>
                @endif
            </div>
            <div class="w-full md:w-1/2 p-6">
                @foreach ($data['questions'] as $item)
                <div class="mb-10">
                    <div class="flex flex-wrap items-center justify-between -m-2 cursor-pointer">
                        <div class="w-auto p-2">
                            <h6 class="font-heading text-3xl text-(--b-heading)">{{ $item['question'] }}</h6>
                        </div>
                        <div class="w-auto p-2">
                            <span>
                                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 7H9V1C9 0.734784 8.89464 0.48043 8.70711 0.292893C8.51957 0.105357 8.26522 0 8 0C7.73478 0 7.48043 0.105357 7.29289 0.292893C7.10536 0.48043 7 0.734784 7 1V7H1C0.734784 7 0.48043 7.10536 0.292893 7.29289C0.105357 7.48043 0 7.73478 0 8C0 8.26522 0.105357 8.51957 0.292893 8.70711C0.48043 8.89464 0.734784 9 1 9H7V15C7 15.2652 7.10536 15.5196 7.29289 15.7071C7.48043 15.8946 7.73478 16 8 16C8.26522 16 8.51957 15.8946 8.70711 15.7071C8.89464 15.5196 9 15.2652 9 15V9H15C15.2652 9 15.5196 8.89464 15.7071 8.70711C15.8946 8.51957 16 8.26522 16 8C16 7.73478 15.8946 7.48043 15.7071 7.29289C15.5196 7.10536 15.2652 7 15 7Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <span>
                                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 0H1C0.734784 0 0.48043 0.105357 0.292893 0.292893C0.105357 0.48043 0 0.734784 0 1C0 1.26522 0.105357 1.51957 0.292893 1.70711C0.48043 1.89464 0.734784 2 1 2H15C15.2652 2 15.5196 1.89464 15.7071 1.70711C15.8946 1.51957 16 1.26522 16 1C16 0.734784 15.8946 0.48043 15.7071 0.292893C15.5196 0.105357 15.2652 0 15 0Z" fill="currentColor"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="overflow-hidden max-h-0 duration-500">
                        <p class="mt-2 text-lg text-(--b-text) font-semibold">{{ $item['answer'] }}</p>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
