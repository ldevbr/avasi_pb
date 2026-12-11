<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-center text-4xl md:text-6xl font-medium mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap -m-4 mb-20">
            @foreach ($data['questions'] as $item)
            <div class="w-full sm:w-1/2 p-4">
                <p class="tracking-tight text-lg font-semibold mb-4">{{ $item['question'] }}</p>
                <p class="tracking-tight text-(--b-text) max-w-lg">{{ $item['answer'] }}</p>
            </div>
            @endforeach
            </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="tracking-tight text-xl font-medium text-center mb-4">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex justify-center">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary h-14 px-5 py-3 inline-flex items-center justify-center gap-2"><x-slot:before><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M13.3333 1.66663H6.66663C3.33329 1.66663 1.66663 3.33329 1.66663 6.66663V17.5C1.66663 17.9583 2.04163 18.3333 2.49996 18.3333H13.3333C16.6666 18.3333 18.3333 16.6666 18.3333 13.3333V6.66663C18.3333 3.33329 16.6666 1.66663 13.3333 1.66663ZM11.6666 12.7083H5.83329C5.49163 12.7083 5.20829 12.425 5.20829 12.0833C5.20829 11.7416 5.49163 11.4583 5.83329 11.4583H11.6666C12.0083 11.4583 12.2916 11.7416 12.2916 12.0833C12.2916 12.425 12.0083 12.7083 11.6666 12.7083ZM14.1666 8.54163H5.83329C5.49163 8.54163 5.20829 8.25829 5.20829 7.91663C5.20829 7.57496 5.49163 7.29163 5.83329 7.29163H14.1666C14.5083 7.29163 14.7916 7.57496 14.7916 7.91663C14.7916 8.25829 14.5083 8.54163 14.1666 8.54163Z" fill="white"></path></svg></x-slot:before></x-pb::button>
        </div>
    </div>
</div>
