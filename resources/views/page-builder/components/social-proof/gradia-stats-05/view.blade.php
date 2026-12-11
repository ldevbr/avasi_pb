<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap items-center -m-4">
          @if ($elements['image'])
          <div class="w-auto p-4">
            <div class="bg-gradient-cyan rounded-full overflow-hidden">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</div>
          </div>
          @endif
          <div class="w-auto xl:flex-1 p-4">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="mb-6 text-(--b-text) text-xl">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['badge'] && filled($data['badge']))
            <h3 class="font-heading font-medium text-(--b-heading) text-xl">{{ $data['badge'] }}</h3>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="p-7 md:max-w-sm mx-auto text-center bg-gradient-cyan2 rounded-3xl">
          <h2 class="mb-6 font-heading font-bold text-9xl sm:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-background)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
