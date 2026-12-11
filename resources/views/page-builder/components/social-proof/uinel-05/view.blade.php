<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-14 xl:mb-28 text-xs text-(--b-text) font-medium uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <div class="flex flex-wrap max-w-6xl mx-auto">
        <div class="p-4 w-1/2 sm:w-1/5">
          @if ($elements['image'])
          <div class="flex p-4 w-16 h-16 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-heading) rounded-4xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
          <h3 class="text-xl text-(--b-heading) font-heading font-medium">{{ $data['title'] }}</h3>
        </div>
        <div class="p-4 w-1/2 sm:w-1/5">
          @if ($elements['image_2'])
          <div class="flex w-16 h-16 p-4 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-heading) rounded-4xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="text-xl text-(--b-heading) font-heading font-medium">{{ $data['subtitle'] }}</h3>
          @endif
        </div>
        <div class="p-4 w-1/2 sm:w-1/5">
          @if ($elements['image_3'])
          <div class="flex w-16 h-16 p-4 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-heading) rounded-4xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="text-xl text-(--b-heading) font-heading font-medium">{{ $data['extra_text'] }}</h3>
          @endif
        </div>
        <div class="p-4 w-1/2 sm:w-1/5">
          @if ($elements['image_4'])
          <div class="flex w-16 h-16 p-4 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-heading) rounded-4xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="text-xl text-(--b-heading) font-heading font-medium">{{ $data['extra_text_2'] }}</h3>
          @endif
        </div>
        <div class="p-4 w-1/2 sm:w-1/5">
          @if ($elements['image_5'])
          <div class="flex w-16 h-16 p-4 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-heading) rounded-4xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="text-xl text-(--b-heading) font-heading font-medium">{{ $data['extra_text_3'] }}</h3>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
