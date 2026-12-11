<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-96 lg:h-128 w-full rounded-xl object-cover', 'placeholderClass' => 'h-96 lg:h-128 w-full rounded-xl object-cover'])
      </div>
      @endif
      <div class="relative w-full lg:w-1/2 px-4">
        <div class="relative lg:pl-10 max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-8 mb-6 lg:mb-10 lg:pr-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 lg:mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-xl text-(--b-accent) underline hover:no-underline font-medium'])
        </div>
      </div>
    </div>
  </div>
</div>
