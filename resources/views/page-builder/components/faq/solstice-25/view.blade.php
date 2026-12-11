<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <h1 class="text-4xl lg:text-5xl font-bold font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-6 max-w-xs">{{ $data['subtitle'] }}</p>
        @endif
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn w-full sm:w-auto py-3 px-5 h-12 border inline-flex items-center justify-center gap-2"><x-slot:before><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M13.3333 1.66669H6.66666C3.33332 1.66669 1.66666 3.33335 1.66666 6.66669V17.5C1.66666 17.9584 2.04166 18.3334 2.49999 18.3334H13.3333C16.6667 18.3334 18.3333 16.6667 18.3333 13.3334V6.66669C18.3333 3.33335 16.6667 1.66669 13.3333 1.66669ZM11.6667 12.7084H5.83332C5.49166 12.7084 5.20832 12.425 5.20832 12.0834C5.20832 11.7417 5.49166 11.4584 5.83332 11.4584H11.6667C12.0083 11.4584 12.2917 11.7417 12.2917 12.0834C12.2917 12.425 12.0083 12.7084 11.6667 12.7084ZM14.1667 8.54169H5.83332C5.49166 8.54169 5.20832 8.25835 5.20832 7.91669C5.20832 7.57502 5.49166 7.29169 5.83332 7.29169H14.1667C14.5083 7.29169 14.7917 7.57502 14.7917 7.91669C14.7917 8.25835 14.5083 8.54169 14.1667 8.54169Z" fill="white"></path></svg></x-slot:before></x-pb::button>
      </div>
      <div class="w-full lg:w-2/3 p-4">
        @foreach ($data['questions'] as $item)
        <div class="mb-3 p-6 cursor-pointer border-b border-(--b-text)/20">
          <div class="flex items-center justify-between gap-6">
            <h2 class="text-lg font-semibold text-(--b-heading)">{{ $item['question'] }}</h2>
            <span class="transform transition duration-200 w-6 h-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
          <div class="overflow-hidden h-0 duration-500">
            <p class="mt-2">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
