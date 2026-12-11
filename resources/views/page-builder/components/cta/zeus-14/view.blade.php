<div class="relative overflow-hidden overflow-x-clip">
  <div class="hidden lg:block absolute bottom-0 left-0 w-1/2">
    @if ($elements['image'])
    <div>
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform rotate-90 w-full', 'placeholderClass' => 'transform rotate-90 w-full aspect-[4/3]'])
    </div>
    @endif
    @if ($elements['images'] && filled($data['images']))
    <div class="flex items-end">
      @foreach ($data['images'] as $item)
      @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'transform rotate-180 w-full', 'placeholderClass' => 'transform rotate-180 w-full aspect-[4/3]'])
      @endforeach
      </div>
    @endif
  </div>
  <div class="container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center -mx-4">
      @if ($elements['image_2'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-xl w-full', 'placeholderClass' => 'rounded-xl w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="relative w-full lg:w-1/2 px-4 order-first lg:order-last">
        <div class="relative lg:pl-10 max-w-lg mb-10 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-8 mb-6 lg:mb-10 lg:pr-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 lg:mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 font-medium leading-normal text-sm'])
        </div>
      </div>
    </div>
  </div>
</div>
