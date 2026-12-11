<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 flex flex-wrap items-end -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight md:max-w-xl text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-1/2 p-8">
        <p class="text-lg text-(--b-heading) font-medium leading-relaxed md:max-w-lg">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap -m-3">
      @foreach ($data['images'] as $item)
      <div class="w-full md:w-1/3 p-3">
        <span class="flex justify-center md:block h-full">
          <div class="relative h-full rounded-3xl overflow-hidden">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-full md:w-full object-cover transform hover:scale-105 transition ease-in-out duration-1000', 'placeholderClass' => 'h-full md:w-full object-cover transform hover:scale-105 transition ease-in-out duration-1000'])
          </div>
        </span>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
