<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block h-52 object-contain', 'placeholderClass' => 'block h-52 object-contain w-full'])
          @endif
          <div class="text-center absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-sm text-(--b-accent) font-bold mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block h-52 object-contain', 'placeholderClass' => 'block h-52 object-contain h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
