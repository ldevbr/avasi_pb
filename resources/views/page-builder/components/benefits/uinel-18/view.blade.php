<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mb-20 xl:mb-24 mx-auto text-center">
      <h2 class="mb-12 text-9xl md:text-9xl xl:text-9xl font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="mb-6">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-60 w-full object-cover rounded-full', 'placeholderClass' => 'h-60 w-full object-cover rounded-full'])
        </div>
        <div class="relative w-4/5 sm:w-1/2 lg:w-3/4">
          <div class="relative p-10 md:px-8 xl:px-20 bg-(--b-background) rounded-3xl">
            <h3 class="mb-2 text-xl font-heading font-medium leading-loose text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
