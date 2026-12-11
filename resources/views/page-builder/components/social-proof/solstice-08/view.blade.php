<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-center -mx-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full xl:w-1/6 p-4">
        <p class="text-(--b-text) text-lg font-semibold text-center">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/6 p-4">
        <div class="py-4 px-3 bg-(--b-background) rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
