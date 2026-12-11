<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <h1 class="text-(--b-heading) text-4xl lg:text-5xl font-bold font-heading mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-accent) mb-6 max-w-xs">{{ $data['subtitle'] }}</p>
        @endif
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary w-full sm:w-auto py-3 px-5 h-12 border inline-flex items-center justify-center gap-2"><x-slot:before><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M13.3333 1.66663H6.66663C3.33329 1.66663 1.66663 3.33329 1.66663 6.66663V17.5C1.66663 17.9583 2.04163 18.3333 2.49996 18.3333H13.3333C16.6666 18.3333 18.3333 16.6666 18.3333 13.3333V6.66663C18.3333 3.33329 16.6666 1.66663 13.3333 1.66663ZM11.6666 12.7083H5.83329C5.49163 12.7083 5.20829 12.425 5.20829 12.0833C5.20829 11.7416 5.49163 11.4583 5.83329 11.4583H11.6666C12.0083 11.4583 12.2916 11.7416 12.2916 12.0833C12.2916 12.425 12.0083 12.7083 11.6666 12.7083ZM14.1666 8.54163H5.83329C5.49163 8.54163 5.20829 8.25829 5.20829 7.91663C5.20829 7.57496 5.49163 7.29163 5.83329 7.29163H14.1666C14.5083 7.29163 14.7916 7.57496 14.7916 7.91663C14.7916 8.25829 14.5083 8.54163 14.1666 8.54163Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
      </div>
      <div class="w-full lg:w-2/3 p-4">
        @foreach ($data['questions'] as $item)
        <div class="mb-3 p-6 border-b border-(--b-accent) cursor-pointer">
          <div class="flex items-center justify-between gap-6">
            <h2 class="text-lg font-semibold text-(--b-heading)">{{ $item['question'] }}</h2>
            <span class="transform transition duration-200 w-6 h-6">
              <svg class="text-(--b-heading)" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
          <div class="overflow-hidden h-0 duration-500">
            <p class="mt-2 text-(--b-heading)">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
