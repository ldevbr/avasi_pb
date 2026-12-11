<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap items-center -m-4">
        <div class="w-full lg:w-1/2 p-4">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="tracking-tight text-(--b-text) font-medium mb-4">{{ $item['text'] }}</p>
            @endforeach
            @endif
            <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium max-w-sm md:max-w-xl mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
            <div class="flex flex-wrap items-center gap-6">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-16 px-6 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full border border-(--b-text)/20 bg-(--b-background) hover:bg-(--b-surface) focus:bg-(--b-surface) focus:ring-4 focus:ring-(--b-text)/20 transition duration-200 w-11 h-11 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewbox="0 0 20 21" fill="none">
                            <path d="M2 3.5C2 2.94772 2.44772 2.5 3 2.5H5.15287C5.64171 2.5 6.0589 2.85341 6.13927 3.3356L6.87858 7.77147C6.95075 8.20451 6.73206 8.63397 6.3394 8.8303L4.79126 9.60437C5.90756 12.3783 8.12168 14.5924 10.8956 15.7087L11.6697 14.1606C11.866 13.7679 12.2955 13.5492 12.7285 13.6214L17.1644 14.3607C17.6466 14.4411 18 14.8583 18 15.3471V17.5C18 18.0523 17.5523 18.5 17 18.5H15C7.8203 18.5 2 12.6797 2 5.5V3.5Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    @if ($elements['note'] && filled($data['note']))
                    <p class="tracking-tight text-lg font-semibold">{{ $data['note'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 p-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:ml-auto object-cover w-full', 'placeholderClass' => 'lg:ml-auto object-cover w-full aspect-[4/3]'])
        </div>
        @endif
    </div>
</div>
