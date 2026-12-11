<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
          @endif
          <h4 class="font-heading text-3xl sm:text-4xl mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-7">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -mx-4 -mb-8">
          @foreach ($data['logos'] as $item)
          <div class="w-1/2 sm:w-1/3 px-4 mb-8">
            <div class="flex h-32 px-4 items-center justify-center bg-(--b-background) rounded-md">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
