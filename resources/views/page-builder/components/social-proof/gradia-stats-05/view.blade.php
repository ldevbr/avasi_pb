<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap items-center -m-4">
          @if ($elements['image'])
          <div class="w-auto p-4">
            <div class="rounded-full overflow-hidden">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
          </div>
          @endif
          <div class="w-auto xl:flex-1 p-4">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="mb-6 text-(--b-text)">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['badge'] && filled($data['badge']))
            <h3 class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</h3>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="p-7 md:max-w-sm mx-auto text-center rounded-3xl">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
