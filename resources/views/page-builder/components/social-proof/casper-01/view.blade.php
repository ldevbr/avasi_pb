<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'hidden md:block absolute top-0 right-0 z-10 -mr-20 mt-20 lg:mt-0 w-28 h-full aspect-[4/3] max-h-[40rem]'])
    @endif
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-20">
        <h2 class="pb-title text-(--b-heading) mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead max-w-md mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/5 px-4 mb-10 sm:mb-0">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
