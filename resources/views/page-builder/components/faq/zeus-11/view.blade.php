<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-4xl mx-auto mb-12">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 lg:w-1/5 mb-6 lg:mb-0 px-4">
          <span class="w-full py-6 text-(--b-button-text) bg-(--b-accent) rounded-xl">
            <span class="text-(--b-button-text)">
                <svg class="mx-auto mb-5" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.65991 17.7087L11.6508 12.5218L16.203 16.0977L20.1084 11.0573" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <circle cx="24.6606" cy="3.60028" r="2.56293" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle>
                  <path d="M17.8994 2.16016H8.20906C4.1938 2.16016 1.7041 5.00379 1.7041 9.01904V19.7956C1.7041 23.8108 4.14499 26.6422 8.20906 26.6422H19.6812C23.6965 26.6422 26.1862 23.8108 26.1862 19.7956V10.4103" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            <p class="text-lg font-semibold text-(--b-button-text)">{{ $item['text'] }}</p>
          </span>
        </div>
        @endforeach
        </div>
    </div>
    @endif
    @if ($elements['items_2'] && filled($data['items_2']))
    <div class="max-w-4xl mx-auto">
      <ul class="space-y-4">
        @foreach ($data['items_2'] as $item)
        <li class="p-12 border rounded-lg">
          <x-pb::button :pb="$pb" :button="$item['button']" class="w-full flex justify-between items-center text-left font-semibold"><x-slot:after><span class="inline-block text-(--b-text) transform"><svg class="shrink-0" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.75 10C0.75 15.108 4.891 19.25 10 19.25C15.108 19.25 19.25 15.108 19.25 10C19.25 4.892 15.108 0.75 10 0.75C4.891 0.75 0.75 4.892 0.75 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M6.52881 8.55774L9.99981 12.0437L13.4708 8.55774" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          <div class="overflow-hidden h-0 duration-500">
              <p class="mt-4 max-w-2xl text-(--b-text) leading-loose">{{ $item['text'] }}</p>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
