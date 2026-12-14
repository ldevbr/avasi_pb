<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container flex flex-wrap items-center -m-9">
      <div class="w-full md:flex-1 p-9">
        <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-auto p-9">
        <div class="p-1 mx-auto overflow-hidden">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])</div>
      </div>
      @endif
    </div>
  </div>
</div>
