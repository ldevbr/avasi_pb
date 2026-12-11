<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent) inline-block px-2 py-1 text-(--b-button-text) text-xs font-bold">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-16 text-(--b-heading) font-bold max-w-lg lg:max-w-3xl">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap -m-4">
            @foreach ($data['questions'] as $item)
            <div class="w-full lg:w-1/2 p-4">
                <div class="bg-(--b-heading) p-12 text-(--b-background)">
                    <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.66663 16C2.66663 23.3638 8.63616 29.3334 16 29.3334C23.3638 29.3334 29.3333 23.3638 29.3333 16C29.3333 8.63622 23.3638 2.66669 16 2.66669C8.63616 2.66669 2.66663 8.63622 2.66663 16ZM19.3333 21.3334H17.3333V14C17.3333 13.6318 17.0348 13.3334 16.6666 13.3334H14C13.6318 13.3334 13.3333 13.6318 13.3333 14C13.3333 14.3682 13.6318 14.6667 14 14.6667H16V21.3334H14C13.6318 21.3334 13.3333 21.6318 13.3333 22C13.3333 22.3682 13.6318 22.6667 14 22.6667H19.3333C19.7015 22.6667 20 22.3682 20 22C20 21.6318 19.7015 21.3334 19.3333 21.3334ZM16 28C22.6274 28 28 22.6274 28 16C28 9.3726 22.6274 4.00002 16 4.00002C9.37254 4.00002 3.99996 9.3726 3.99996 16C3.99996 22.6274 9.37254 28 16 28ZM17.3333 10C17.3333 9.63183 17.0348 9.33335 16.6666 9.33335H15.3333C14.9651 9.33335 14.6666 9.63183 14.6666 10V11.3334C14.6666 11.7015 14.9651 12 15.3333 12H16.6666C17.0348 12 17.3333 11.7015 17.3333 11.3334V10Z" fill="currentColor"></path>
                    </svg>
                    <h6 class="text-(--b-background) max-w-md text-xl font-bold mb-8 mt-4">{{ $item['question'] }}</h6>
                    <p class="text-(--b-background) max-w-md">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
