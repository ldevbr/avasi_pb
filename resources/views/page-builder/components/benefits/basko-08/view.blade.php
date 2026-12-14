<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-20">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap -m-6">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 p-6">
              <h3 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p>{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
