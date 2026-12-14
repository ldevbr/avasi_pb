<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-xl">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="text-sm mb-8 max-w-max px-5 py-2.5 uppercase text-(--b-accent) rounded-full">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="pb-card group relative font-heading px-10 py-5 w-full lg:w-auto uppercase text-(--b-background) text-xs font-semibold bg-(--b-heading) overflow-hidden">
            <p class="pb-lead relative z-10">{{ $data['subtitle'] }}</p>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto w-full aspect-[4/3] max-h-[40rem]'])</div>
      @endif
    </div>
  </div>
</div>
