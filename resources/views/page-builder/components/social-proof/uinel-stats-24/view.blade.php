<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center px-8 mb-12 justify-between rounded-3xl">
      <h3 class="text-xl md:text-4xl font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="flex items-center justify-center px-5 py-2 font-bold text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['subtitle'] }}</div>
      @endif
    </div>
  </div>
</div>
