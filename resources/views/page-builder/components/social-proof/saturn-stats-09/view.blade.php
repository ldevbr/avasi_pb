<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mx-0">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-5 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex mb-4 items-start">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-3 w-full', 'placeholderClass' => 'mr-3 w-full aspect-[4/3]'])
                <span class="text-(--b-text)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="relative">
            <div class="relative max-w-xl mx-auto lg:mr-0 pt-14 px-8 md:px-14 pb-8 bg-(--b-background) rounded-4xl shadow-xl">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h4 class="block text-3xl font-semibold mb-2 text-(--b-heading)">{{ $data['subtitle'] }}</h4>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-lg font-semibold text-(--b-accent) mb-10">{{ $data['extra_text'] }}</p>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="max-w-md">
                <div class="flex flex-wrap items-center -mx-4">
                  @foreach ($data['items_2'] as $item)
                  <div class="w-full sm:w-1/2 px-4 mb-8 sm:mb-0 pb-9 sm:pb-0 border-b border-(--b-text)/20 sm:border-b-0">
                    <div>
                      <div class="flex w-14 h-14 mb-6 items-center justify-center bg-(--b-accent)/10 rounded-full">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                      </div>
                      <span class="block text-(--b-text) mb-2">{{ $item['title'] }}</span>
                      <span class="block text-5xl font-bold mb-2">{{ $item['text'] }}</span>
                      <span class="inline-flex py-1 pl-1.5 pr-2 items-center justify-center rounded-md bg-(--b-accent)/10">
                        @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                        <span class="ml-1 text-sm font-semibold text-(--b-accent)">{{ $item['extra_text'] }}</span>
                      </span>
                    </div>
                  </div>
                  @endforeach
                  </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
