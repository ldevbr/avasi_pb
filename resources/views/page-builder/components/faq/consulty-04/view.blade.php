<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col justify-between gap-4 h-full">
                <div>
                    <h1 class="font-heading tracking-tight text-5xl font-medium mb-6 max-w-sm text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="tracking-tight">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="tracking-tight text-xl font-medium mb-4">{{ $data['extra_text'] }}</p>
                    @endif
                    <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary h-14 px-5 py-3 inline-flex items-center justify-center gap-2"><x-slot:before><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M13.3333 1.66663H6.66663C3.33329 1.66663 1.66663 3.33329 1.66663 6.66663V17.5C1.66663 17.9583 2.04163 18.3333 2.49996 18.3333H13.3333C16.6666 18.3333 18.3333 16.6666 18.3333 13.3333V6.66663C18.3333 3.33329 16.6666 1.66663 13.3333 1.66663ZM11.6666 12.7083H5.83329C5.49163 12.7083 5.20829 12.425 5.20829 12.0833C5.20829 11.7416 5.49163 11.4583 5.83329 11.4583H11.6666C12.0083 11.4583 12.2916 11.7416 12.2916 12.0833C12.2916 12.425 12.0083 12.7083 11.6666 12.7083ZM14.1666 8.54163H5.83329C5.49163 8.54163 5.20829 8.25829 5.20829 7.91663C5.20829 7.57496 5.49163 7.29163 5.83329 7.29163H14.1666C14.5083 7.29163 14.7916 7.57496 14.7916 7.91663C14.7916 8.25829 14.5083 8.54163 14.1666 8.54163Z" fill="white"></path></svg></x-slot:before></x-pb::button>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/2 p-4">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="tracking-tight text-(--b-text) font-medium mb-6">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @foreach ($data['questions'] as $item)
            <div class="border border-(--b-text)/20 rounded-lg mb-8">
                <div class="bg-(--b-background) px-7 py-5 border-b border-(--b-text)/20 rounded-tr-lg rounded-tl-lg cursor-pointer">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">{{ $item['question'] }}</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500">
                        <p class="tracking-tight text-(--b-text) max-w-xl mt-4">{{ $item['answer'] }}</p>
                    </div>
                </div>
                <div class="bg-(--b-background) px-7 py-5 border-b border-(--b-text)/20 cursor-pointer">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">{{ $item['extra_text'] }}</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500">
                        <p class="tracking-tight text-(--b-text) max-w-xl mt-4">{{ $item['extra_text_2'] }}</p>
                    </div>
                </div>
                <div class="bg-(--b-background) px-7 py-5 border-b border-(--b-text)/20 cursor-pointer">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">{{ $item['extra_text_3'] }}</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500">
                        <p class="tracking-tight text-(--b-text) max-w-xl mt-4">{{ $item['extra_text_4'] }}</p>
                    </div>
                </div>
                <div class="bg-(--b-background) px-7 py-5 rounded-br-lg rounded-bl-lg">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">{{ $item['extra_text_5'] }}</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500">
                        <p class="tracking-tight text-(--b-text) max-w-xl mt-4">{{ $item['extra_text_6'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
