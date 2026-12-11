<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-lg">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-9 font-heading max-w-max px-5 py-2.5 uppercase font-semibold text-xs tracking-wider text-(--b-background) bg-gradient-green rounded-10">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <h2 class="mb-6 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="group p-0.5 mb-8 font-heading block w-full md:w-auto text-base text-(--b-heading) font-bold bg-(--b-background) hover:bg-(--b-surface) bg-gradient-cyan overflow-hidden rounded-md">
            <div class="relative py-4 px-9 bg-(--b-background) rounded-sm">
              <p class="relative z-10">{{ $data['subtitle'] }}</p>
            </div>
          </span>
          @endif
        </div>
      </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center -m-6 xl:-m-14">
          @foreach ($data['items_2'] as $item)
          <div class="w-full lg:w-auto p-6 xl:p-14">
            <div class="text-center mx-auto">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-4 w-full', 'placeholderClass' => 'mb-4 w-full aspect-[4/3]'])
              <h3 class="mb-0.5 font-heading font-bold text-xl text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-xs text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
