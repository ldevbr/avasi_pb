<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-10">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-surface) h-1 w-1"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <h1 class="text-center font-heading text-4xl sm:text-6xl md:text-7xl mb-24 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap justify-center -mx-4 mb-20">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-auto px-4 mb-8 md:mb-0">
        <span class="h-full max-w-sm mx-auto flex flex-col pt-12 px-14 bg-(--b-background) rounded-xl">
          <h5 class="max-w-xs 3xl:pr-10 font-heading text-xl mb-14 text-(--b-heading)">{{ $item['title'] }}</h5>
          <div class="text-right mt-auto pb-10">
            <span class="inline-block">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </span>
      </div>
      @endforeach
      </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 text-center font-medium border'])</div>
  </div>
</div>
