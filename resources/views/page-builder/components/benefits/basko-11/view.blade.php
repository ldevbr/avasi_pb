<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl">
          <h2 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-20 text-xl tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          <div class="max-w-md">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-8 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            <div class="flex flex-wrap justify-between -m-2">
              @foreach ($data['benefits'] as $item)
              <div class="w-auto p-2">
                <ul class="-m-2">
                  @foreach ($pb->lines($item['features']) as $line)
                  <li class="flex items-center p-2">
                    <svg class="mr-3" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4.58398 11.917L8.25065 15.5837L17.4173 6.41699" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span class="font-medium tracking-tight">{{ $line }}</span>
                  </li>
                  @endforeach
                  </ul>
              </div>
              @endforeach
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
