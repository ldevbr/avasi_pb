<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-6 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) text-center font-bold font-heading tracking-px-n leading-none md:max-w-xl mx-auto">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-20 text-lg text-(--b-text) text-center font-medium leading-normal md:max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="relative overflow-hidden border border-(--b-text)/20 rounded-4xl md:max-w-3xl mx-auto">
      <div class="flex flex-wrap divide-y md:divide-x md:divide-y-0 divide-(--b-text)/20">
        @foreach ($data['plans'] as $item)
        <div class="w-full md:w-1/2">
          <div class="px-11 pt-10 pb-12 bg-(--b-surface)">
            <svg class="mb-9" width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19.5 34L18 40L16 42H32L30 40L28.5 34M6 26H42M10 34H38C40.2091 34 42 32.2091 42 30V10C42 7.79086 40.2091 6 38 6H10C7.79086 6 6 7.79086 6 10V30C6 32.2091 7.79086 34 10 34Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <p class="mb-3 text-(--b-text) font-semibold leading-normal">{{ $item['name'] }}</p>
            <h3 class="mb-11 text-3xl text-(--b-heading) font-bold leading-snug">{{ $item['text'] }}</h3>
            <ul class="mb-11">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                </svg>
                <p class="text-(--b-heading) font-semibold leading-normal">{{ $line }}</p>
              </li>
              @endforeach
              </ul>
            <div class="md:inline-block">
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn py-4 px-10 w-full font-semibold ease-in-out'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
