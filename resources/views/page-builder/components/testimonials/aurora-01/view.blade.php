<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="max-w-2xl mx-auto mb-20 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-flex items-center h-6 mb-6 px-2 text-xs uppercase font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['testimonials'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
          <div class="flex flex-col max-w-sm mx-auto lg:max-w-none items-start h-full p-8 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block h-8 mb-8', 'placeholderClass' => 'block h-8 mb-8 size-10 rounded-full'])
            <div class="pr-4">
              <p class="text-lg text-(--b-background)/50 font-medium mb-20">{{ $item['quote'] }}</p>
              <div class="flex items-center mt-auto">
                @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'block h-12 w-12 rounded-full', 'placeholderClass' => 'block h-12 w-12 rounded-full size-10'])
                <div class="pl-4">
                  <span class="block font-semibold text-(--b-background)/50">{{ $item['name'] }}</span>
                  <span class="text-sm text-(--b-background)/70">{{ $item['role'] }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
