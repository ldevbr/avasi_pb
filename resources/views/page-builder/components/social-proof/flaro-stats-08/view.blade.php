<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="relative mx-auto overflow-hidden transform hover:-translate-y-4 transition ease-in-out duration-1000">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
