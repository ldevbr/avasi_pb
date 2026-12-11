<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2 p-4">
        <p class="text-(--b-heading) text-lg font-bold font-heading">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <div class="w-full lg:w-1/2 p-4">
        <div class="flex flex-wrap items-center">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 xl:w-1/4 py-6 px-3">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
