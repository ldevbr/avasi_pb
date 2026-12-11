<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="container px-4 mx-auto">
      <div class="relative z-10 flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-button-text) bg-(--b-accent) uppercase rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="mb-6 text-3xl md:text-5xl lg:text-6xl leading-tight text-(--b-heading) font-bold tracking-tight">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-8 text-lg md:text-xl text-(--b-text) font-medium">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="flex flex-wrap mb-8 md:mb-16">
            <div class="w-full md:w-auto py-1 md:py-0 md:mr-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-7 w-full text-base md:text-lg leading-4 font-medium text-center shadow-xs'])</div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto py-1 md:py-0">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block py-5 px-7 w-full text-base md:text-lg leading-4 font-medium text-center shadow-xs'])</div>
            @endif
          </div>
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex flex-wrap -mx-3">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-auto px-3 mb-6 lg:mb-0">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
            </div>
            @endforeach
            </div>
          @endif
        </div>
        @if ($elements['image'])
        <div class="w-full md:hidden px-4">
          <div class="relative mx-auto">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-56 mx-auto object-cover', 'placeholderClass' => 'h-56 mx-auto object-cover w-full'])
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['image_2'])
    <div class="md:absolute md:-right-80 md:top-1/2 md:transform md:-translate-y-1/2 md:translate-x-64 lg:translate-x-32 xl:-translate-x-7 md:mt-12 hidden md:block">
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'relative z-10 w-full', 'placeholderClass' => 'relative z-10 w-full aspect-[4/3]'])
    </div>
    @endif
  </div>
</div>
