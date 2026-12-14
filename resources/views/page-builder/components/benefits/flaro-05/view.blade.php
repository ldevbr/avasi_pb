<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="xl:pt-12">
          <h2 class="pb-title mb-7 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading)/80">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="flex flex-wrap justify-center">
          <div class="relative inline-block rounded-3xl overflow-hidden shadow-2xl transform hover:-translate-y-16 transition ease-in-out duration-1000">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="flex flex-wrap h-full xl:pb-12">
          <div class="flex flex-wrap self-end -m-10">
            @foreach ($data['benefits'] as $item)
            <div class="w-full p-10">
              <div class="md:max-w-sm">
                <h3 class="pb-heading mb-5 text-(--b-heading)">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading)/70">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            <div class="w-full px-10">
              <div class="h-px bg-(--b-heading)/10"></div>
            </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
