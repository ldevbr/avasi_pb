<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 md:-mx-6 xl:-mx-8">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['subtitle'] }}</p>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text'] }}</p>
              </div>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
            </div>
            @if ($elements['note'] && filled($data['note']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['note'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['extra_text_3'] }}</p>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text_4'] }}</p>
              </div>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items_2'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
              @endif
            </div>
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['extra_text_5'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos_2'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_6'] }}</h2>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['extra_text_7'] }}</p>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text_8'] }}</p>
              </div>
              @endif
              @if ($elements['items_3'] && filled($data['items_3']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items_3'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
              @endif
            </div>
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['extra_text_9'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos_3'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16 lg:mb-0">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_10'] }}</h2>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['extra_text_11'] }}</p>
              @endif
              @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text_12'] }}</p>
              </div>
              @endif
              @if ($elements['items_4'] && filled($data['items_4']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items_4'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @if ($elements['link_2'])
              @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
              @endif
            </div>
            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['extra_text_13'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos_4'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16 sm:mb-0">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_14'] }}</h2>
              @endif
              @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['extra_text_15'] }}</p>
              @endif
              @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text_16'] }}</p>
              </div>
              @endif
              @if ($elements['items_5'] && filled($data['items_5']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items_5'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @if ($elements['link_3'])
              @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
              @endif
            </div>
            @if ($elements['extra_text_17'] && filled($data['extra_text_17']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['extra_text_17'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos_5'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8">
        <div class="relative bg-(--b-surface) rounded-4xl">
          <div class="px-4 pb-12">
            <div class="relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) rounded-4xl shadow-2xl">
              @if ($elements['extra_text_18'] && filled($data['extra_text_18']))
              <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_18'] }}</h2>
              @endif
              @if ($elements['extra_text_19'] && filled($data['extra_text_19']))
              <p class="mb-10 text-(--b-text) font-heading">{{ $data['extra_text_19'] }}</p>
              @endif
              @if ($elements['extra_text_20'] && filled($data['extra_text_20']))
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm font-heading font-medium tracking-tighter">{{ $data['extra_text_20'] }}</p>
              </div>
              @endif
              @if ($elements['items_6'] && filled($data['items_6']))
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($data['items_6'] as $item)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
                </div>
                @endforeach
                </div>
              @endif
              @if ($elements['link_4'])
              @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn block py-5 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])
              @endif
            </div>
            @if ($elements['extra_text_21'] && filled($data['extra_text_21']))
            <p class="mb-5 text-center text-(--b-text)">{{ $data['extra_text_21'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos_6'] as $item)
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endforeach
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
