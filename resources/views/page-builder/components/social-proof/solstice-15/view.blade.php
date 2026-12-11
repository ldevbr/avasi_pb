<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/3 p-4">
        <p class="text-(--b-accent) text-lg font-semibold">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <div class="w-full lg:w-2/3 p-4">
        <div class="flex flex-wrap items-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 xl:w-1/4 p-4">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
