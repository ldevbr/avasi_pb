<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="max-w-3xl mb-20">
        <h1 class="font-heading text-6xl sm:text-8xl lg:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-col sm:flex-row mb-10 items-center">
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
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-5 lg:mb-0">
          <div class="h-full pt-10 pb-10 px-8 border rounded-4xl">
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
        <div class="w-full lg:w-1/3 px-4 mb-5 lg:mb-0">
          <div class="relative h-full pt-10 pb-10 px-8 border rounded-4xl overflow-hidden">
            @if ($elements['note'] && filled($data['note']))
            <span class="block mb-2 text-xl font-medium">{{ $data['note'] }}</span>
            @endif
            <div class="flex mb-4 items-end">
              @foreach ($data['plans'] as $item)
              <h3 class="text-7xl tracking-tighter text-(--b-heading)">{{ $item['price'] }}</h3>
              @endforeach
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="ml-2 text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</span>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span class="hidden ml-2 text-lg text-(--b-text)">{{ $data['extra_text_7'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <p class="text-(--b-text) mb-8">{{ $data['extra_text_8'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block mb-16 py-5 px-4 text-center leading-none font-medium'])
            @endif
            @if ($elements['items_2'] && filled($data['items_2']))
            <ul>
              @foreach ($data['items_2'] as $item)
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
        <div class="w-full lg:w-1/3 px-4">
          <div class="h-full pt-10 pb-10 px-8 border rounded-4xl">
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <span class="block mb-2 text-xl font-medium">{{ $data['extra_text_9'] }}</span>
            @endif
            <div class="flex mb-4 items-end">
              @if ($elements['items_3'] && filled($data['items_3']))
              @foreach ($data['items_3'] as $item)
              <h3 class="text-7xl tracking-tighter text-(--b-heading)">{{ $item['text'] }}</h3>
              @endforeach
              @endif
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <span class="ml -2 text-lg text-(--b-text)">{{ $data['extra_text_10'] }}</span>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <span class="ml -2 text-lg text-(--b-text)">{{ $data['extra_text_11'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
            <p class="text-(--b-text) mb-8">{{ $data['extra_text_12'] }}</p>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary block mb-16 py-5 px-4 text-center leading-none font-medium border-1.5'])
            @endif
            @if ($elements['items_4'] && filled($data['items_4']))
            <ul>
              @foreach ($data['items_4'] as $item)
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
      </div>
    </div>
  </div>
</div>
