<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-lg">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="text-sm mb-9 max-w-max px-5 py-2.5 uppercase text-(--b-heading)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="pb-card group p-0.5 mb-8 font-heading block w-full md:w-auto text-base text-(--b-heading) font-bold bg-(--b-background) hover:bg-(--b-surface) overflow-hidden">
            <div class="pb-card relative py-4 px-9 bg-(--b-background)">
              <p class="pb-lead relative z-10">{{ $data['subtitle'] }}</p>
            </div>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center -m-6 xl:-m-14">
          @foreach ($data['items_2'] as $item)
          <div class="w-full lg:w-auto p-6 xl:p-14">
            <div class="text-center mx-auto">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-4 w-full aspect-[4/3] max-h-[40rem]'])
              <h3 class="pb-heading mb-0.5 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
