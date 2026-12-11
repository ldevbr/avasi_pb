<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="flex flex-wrap -mx-4 items-end mb-20">
        <div class="w-full lg:w-5/12 px-4 mb-20 lg:mb-0">
          <h1 class="font-heading text-6xl sm:text-8xl lg:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="w-full lg:w-7/12 px-4">
          <div class="flex flex-col sm:flex-row mb-10 items-center justify-end">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="text-xl">{{ $data['subtitle'] }}</span>
            @endif
            <div class="inline-flex p-0.5 my-4 sm:my-0 sm:mx-4 lg:mx-8 bg-(--b-heading) rounded-full text-(--b-background)">
                <span class="inline-block w-7 h-7 bg-(--b-background) rounded-full"></span>
                <span class="inline-block w-7 h-7 rounded-full"></span>
            </div>
            <div class="inline-flex items-center">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="inline-block mr-3 text-xl text-(--b-text)">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="inline-block py-1.5 px-3 text-xs border-1.5 border-(--b-text)/20 rounded-full">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="border border-(--b-text)/20 rounded-4xl">
        <div class="flex flex-wrap">
          <div class="w-full lg:w-1/3">
            <div class="h-full pt-10 pb-10 px-8">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="block mb-2 text-xl font-medium">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h3 class="text-7xl tracking-tighter mb-4 text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <p class="text-(--b-text) mb-8">{{ $data['extra_text_5'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block mb-16 py-5 px-4 text-center leading-none font-medium border-1.5'])
              @if ($elements['items'] && filled($data['items']))
              <ul>
                @foreach ($data['items'] as $item)
                <li class="flex items-center mb-4">
                  <svg width="21" height="22" viewbox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect y="0.5" width="21" height="21" rx="10.5" fill="black"></rect>
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </svg>
                  <span class="ml-4">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
          @foreach ($data['plans'] as $item)
          <div class="w-full lg:w-1/3">
            <div class="relative h-full pt-10 pb-10 px-8 overflow-hidden">
              <span class="block mb-2 text-xl font-medium">{{ $item['name'] }}</span>
              <div class="flex mb-4 items-end">
                <h3 class="text-7xl tracking-tighter text-(--b-heading)">{{ $item['price'] }}</h3>
                <h3 class="hidden text-7xl tracking-tighter text-(--b-heading)">{{ $item['text'] }}</h3>
                <span class="ml-2 text-lg text-(--b-text)">{{ $item['period'] }}</span>
                <span class="ml-2 text-lg text-(--b-text)">{{ $item['extra_text'] }}</span>
              </div>
              <p class="text-(--b-text) mb-8">{{ $item['extra_text_2'] }}</p>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block mb-16 py-5 px-4 text-center leading-none font-medium'])
              <ul>
                @foreach ($pb->lines($item['features']) as $line)
                <li class="flex items-center mb-4">
                  <svg width="21" height="22" viewbox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect y="0.5" width="21" height="21" rx="10.5" fill="black"></rect>
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </svg>
                  <span class="ml-4">{{ $line }}</span>
                </li>
                @endforeach
                </ul>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
