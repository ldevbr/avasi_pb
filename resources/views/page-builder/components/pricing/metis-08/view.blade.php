<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mb-16">
      <h2 class="mb-4 text-3xl lg:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-base lg:text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="bg-(--b-background) border rounded-sm shadow-sm">
      @foreach ($data['plans'] as $item)
      <div class="border-b">
        <div class="flex flex-wrap p-6 -mx-3">
          <div class="w-full lg:w-1/6 text-center lg:text-left text-lg lg:text-base font-semibold lg:font-normal mb-2 lg:mb-0 px-3">{{ $item['name'] }}</div>
          <div class="w-full lg:w-4/6 mb-6 lg:mb-0 px-3">
            <p class="mb-4 lg:mb-6 leading-loose">{{ $item['text'] }}</p>
            <ul class="flex flex-col lg:flex-row justify-start space-y-2 lg:space-y-0 lg:space-x-8">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex">
                <svg class="h-6 w-6 mr-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-(--b-text)">{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full lg:w-1/6 self-center text-xs px-3">
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block mb-2 py-4 text-center font-semibold'])
            <p class="text-center text-(--b-text)">{{ $item['period'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
