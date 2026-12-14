<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <h1 class="mb-1 text-(--b-heading)">{{ $data['subtitle'] }}</h1>
    @endif
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <p class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</p>
    @endif
  </div>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
