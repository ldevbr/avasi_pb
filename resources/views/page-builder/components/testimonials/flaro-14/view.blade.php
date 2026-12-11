<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="mb-4 text-lg text-(--b-heading) font-medium text-center">{{ $data['badge'] }}</p>
    @endif
    <h2 class="mb-24 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:flex-1 p-8">
        <div class="flex flex-col items-center max-w-lg mx-auto">
          <div class="flex flex-wrap -m-1.5 mb-7">
            <div class="w-auto p-1.5">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
            </div>
            <div class="w-auto p-1.5">
              <h3 class="font-semibold text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="text-(--b-text)">{{ $item['role'] }}</p>
            </div>
          </div>
          <p class="mb-8 text-xl font-medium text-center">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
        </div>
      </div>
      @endforeach
      <div class="hidden md:flex md:items-center md:w-auto">
        <div class="w-px h-28 bg-(--b-surface)"></div>
      </div>
      </div>
  </div>
</div>
