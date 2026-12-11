<div class="relative overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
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
      @if ($elements['image'])
      <div class="relative w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-xl object-cover lg:h-128', 'placeholderClass' => 'rounded-xl object-cover lg:h-128 w-full'])
      </div>
      @endif
    </div>
  </div>
</div>
