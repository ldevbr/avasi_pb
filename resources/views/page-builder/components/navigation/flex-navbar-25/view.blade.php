<div class="p-8 overflow-x-clip">
  <div class="flex flex-wrap -m-2">
    <div class="w-auto p-2">
    </div>
    <div class="flex-1 p-2">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h2 class="mb-2 font-semibold text-(--b-heading) text-3xl">{{ $data['subtitle'] }}</h2>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="text-(--b-text) font-medium">{{ $data['extra_text'] }}</p>
      @endif
    </div>
  </div>
</div>
