<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'hidden md:block absolute top-0 right-0 z-10 -mr-20 mt-20 lg:mt-52 w-28 h-full aspect-[4/3] max-h-[40rem]'])
    @endif
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="max-w-4xl mx-auto mb-16">
        <div class="flex flex-wrap -mx-4 -mb-10">
          @foreach ($data['logos'] as $item)
          <div class="w-full sm:w-1/3 px-4 mb-10">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-md text-center mx-auto">
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
