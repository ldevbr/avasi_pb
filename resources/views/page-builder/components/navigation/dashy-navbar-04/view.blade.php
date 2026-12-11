<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <h1 class="font-heading mb-1 text-2xl font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h1>
    @endif
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <p class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</p>
    @endif
  </div>
</div>
