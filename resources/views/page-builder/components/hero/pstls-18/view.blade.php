<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap">
      <div class="bg-(--b-accent)/10 px-6 md:px-14 py-14 xl:py-20 xl:px-24 mb-14 md:max-w-sm lg:max-w-lg xl:max-w-2xl">
        <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead max-w-md mb-6">{{ $data['subtitle'] }}</p>
        @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-auto'])
      </div>
      <div class="max-w-sm w-full ml-auto xl:ml-0 xl:pl-6">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => '-mt-20 xl:mt-36 xl:-ml-28 w-full aspect-[4/3] max-h-[40rem]'])
        @endif
        <span class="block"></span></div>
    </div>
  </div>
</div>
