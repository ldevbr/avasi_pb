<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-4 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-11 text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="flex flex-wrap">
          @foreach ($data['benefits'] as $item)
          <div class="w-full">
            <div class="lg:max-w-sm p-0.5">
              <div class="p-7">
                <div class="flex flex-wrap -m-2 mb-4">
                  <div class="w-auto p-2"></div>
                  <div class="w-auto p-2">
                    <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                  </div>
                </div>
                <p class="text-(--b-text)">{{ $item['text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
      @endif
    </div>
  </div>
</div>
