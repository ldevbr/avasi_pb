<div class="bg-no-repeat overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-16">
      <h2 class="max-w-lg mx-auto mb-4 text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-sm mx-auto text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-6">
        <div class="pt-16 pb-8 px-4 text-center bg-(--b-background) rounded-sm shadow-sm">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-20 mb-6 mx-auto', 'placeholderClass' => 'h-20 mb-6 mx-auto w-full'])
          <h3 class="mb-2 text-4xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
          <span class="text-4xl text-(--b-accent) font-bold font-heading">{{ $item['price'] }}</span>
          <p class="mt-2 mb-8 text-(--b-text)">{{ $item['period'] }}</p>
          <div class="flex flex-col items-center mb-8">
            <ul class="text-(--b-text)">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex mb-3">
                <svg class="w-6 h-6 mr-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div>@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block sm:inline-block py-4 px-6 mb-4 sm:mb-0 sm:mr-3 text-xs text-center font-semibold leading-none'])@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary block sm:inline-block py-4 px-6 text-xs text-center font-semibold leading-none border'])</div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
