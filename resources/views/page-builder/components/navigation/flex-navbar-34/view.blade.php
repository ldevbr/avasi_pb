<div class="p-8 overflow-x-clip">
  <div class="flex flex-wrap items-center -m-2">
    <div class="w-auto p-2">
    </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <div class="flex-1 p-2">
      <h2 class="font-semibold text-(--b-heading) text-3xl">{{ $data['subtitle'] }}</h2>
    </div>
    @endif
  </div>
</div>
