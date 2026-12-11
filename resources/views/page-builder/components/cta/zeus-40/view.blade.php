<div class="relative overflow-x-clip">
  <div class="hidden lg:block absolute bottom-0 right-0 w-1/2">
    @if ($elements['image'])
    <div>
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'ml-auto w-full', 'placeholderClass' => 'ml-auto w-full aspect-[4/3]'])
    </div>
    @endif
    @if ($elements['images'] && filled($data['images']))
    <div class="flex items-end">
      @foreach ($data['images'] as $item)
      @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-1/3 ml-auto', 'placeholderClass' => 'w-1/3 ml-auto aspect-[4/3]'])
      @endforeach
      </div>
    @endif
  </div>
  <div class="relative container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-8 mb-6 lg:mb-10 lg:pr-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 lg:mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 text-sm font-medium leading-normal'])
        </div>
      </div>
      @if ($elements['image_2'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-xl lg:max-w-2xl w-full', 'placeholderClass' => 'rounded-xl lg:max-w-2xl w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
