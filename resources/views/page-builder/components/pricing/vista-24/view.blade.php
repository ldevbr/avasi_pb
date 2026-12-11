<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-center text-5xl font-bold mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading)/70 text-center mb-16">{{ $data['subtitle'] }}</p>
        @endif
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="border-t border-b border-(--b-text)/30 py-8 relative mb-24">
        <div class="flex flex-wrap items-center justify-center -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
            </div>
            @endforeach
            </div>
    </div>
    @endif
    <div class="container mx-auto px-4">
        <div class="rounded-2xl bg-(--b-accent) border border-(--b-text)/30 p-10 max-w-2xl mx-auto bg-transparent relative z-50">
            <div class="flex items-start justify-between mb-10">
                @if ($elements['items'] && filled($data['items']))
                <div>
                    @foreach ($data['items'] as $item)
                    <p class="text-(--b-heading) text-3xl font-semibold mb-2">{{ $item['text'] }}</p>
                    @endforeach
                    </div>
                @endif
                <div class="p-1 rounded-full border border-(--b-background)/20 bg-(--b-heading)/5 flex items-center gap-4">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'py-1 px-3 text-(--b-heading) text-sm font-medium'])
                    @if ($elements['note'] && filled($data['note']))
                    <span class="flex-1 py-1 px-3 flex items-center justify-center gap-2">{{ $data['note'] }}</span>
                    @endif
                </div>
            </div>
            <div class="flex items-end gap-1 flex-wrap mb-5">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h2 class="text-(--b-heading) text-5xl font-semibold">{{ $data['extra_text'] }}</h2>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="text-(--b-heading)/50 mb-1">{{ $data['extra_text_2'] }}</span>
                @endif
            </div>
            <div class="relative h-3 mb-5">
                <div class="flex h-full">
                    <div class="w-1/3 bg-(--b-accent) rounded-tl-3xl rounded-bl-3xl"></div>
                    <div class="w-2/3 bg-(--b-heading)/20 rounded-tr-3xl rounded-br-3xl"></div>
                </div>
                <div class="absolute left-1/3 top-1/2 transform -translate-y-1/2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" fill="currentColor" stroke="currentColor" stroke-width="4"></circle>
                        <circle cx="12" cy="12" r="4" fill="white"></circle>
                    </svg>
                </div>
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-heading) text-sm mb-10">{{ $data['extra_text_3'] }}</p>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="group relative inline-block p-0.5 mb-8 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                    <p class="text-(--b-button-text)">{{ $data['extra_text_4'] }}</p>
                </div>
            </span>
            @endif
            <div class="w-full h-px bg-(--b-heading)/10 mb-10"></div>
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="flex flex-wrap -m-4">
                @foreach ($data['items_2'] as $item)
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" opacity="0.5" viewbox="0 0 20 20" fill="none">
                            <path d="M13.3334 3.54169C13.3334 4.57502 12.4917 5.41669 11.4584 5.41669H8.54175C8.02508 5.41669 7.55841 5.20835 7.21675 4.86669C6.87508 4.52502 6.66675 4.05835 6.66675 3.54169C6.66675 2.50835 7.50841 1.66669 8.54175 1.66669H11.4584C11.9751 1.66669 12.4417 1.87502 12.7834 2.21669C13.1251 2.55835 13.3334 3.02502 13.3334 3.54169Z" fill="white"></path>
                            <path d="M15.6916 4.1917C15.4999 4.03336 15.2833 3.90836 15.0499 3.8167C14.8083 3.72503 14.5666 3.9167 14.5166 4.1667C14.2333 5.5917 12.9749 6.6667 11.4583 6.6667H8.54159C7.70825 6.6667 6.92492 6.3417 6.33325 5.75003C5.89992 5.3167 5.59992 4.7667 5.48325 4.17503C5.43325 3.92503 5.18325 3.72503 4.94159 3.82503C3.97492 4.2167 3.33325 5.10003 3.33325 6.87503V15C3.33325 17.5 4.82492 18.3334 6.66659 18.3334H13.3333C15.1749 18.3334 16.6666 17.5 16.6666 15V6.87503C16.6666 5.5167 16.2916 4.68336 15.6916 4.1917ZM6.66659 10.2084H9.99992C10.3416 10.2084 10.6249 10.4917 10.6249 10.8334C10.6249 11.175 10.3416 11.4584 9.99992 11.4584H6.66659C6.32492 11.4584 6.04159 11.175 6.04159 10.8334C6.04159 10.4917 6.32492 10.2084 6.66659 10.2084ZM13.3333 14.7917H6.66659C6.32492 14.7917 6.04159 14.5084 6.04159 14.1667C6.04159 13.825 6.32492 13.5417 6.66659 13.5417H13.3333C13.6749 13.5417 13.9583 13.825 13.9583 14.1667C13.9583 14.5084 13.6749 14.7917 13.3333 14.7917Z" fill="white"></path>
                        </svg>
                        <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
