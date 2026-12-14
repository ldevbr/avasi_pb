<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap xl:items-center -m-8 xl:-m-10">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 xl:w-auto p-8 xl:p-10">
        <span class="block overflow-hidden rounded-3xl">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full transform hover:scale-105 transition ease-in-out duration-1000 aspect-[4/3] max-h-[40rem]'])
        </span>
      </div>
      @endif
      <div class="w-full md:w-1/2 xl:flex-1 p-8 xl:p-10">
        <div class="md:max-w-xl">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="mb-11 pb-32 border-b">
            <h3 class="pb-lead md:max-w-lg text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          </div>
          @endif
          <div class="flex flex-wrap -m-8">
            @foreach ($data['benefits'] as $item)
            <div class="w-auto md:w-1/2 p-8">
              <div class="md:max-w-xs">
                <h3 class="pb-heading mb-4 text-(--b-accent)">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading)">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
