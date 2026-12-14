<div class="p-8 overflow-x-clip">
  <div class="flex flex-wrap items-center -m-2">
    <div class="w-full md:w-1/2 p-2">
      <div class="flex flex-wrap -m-2">
        <div class="w-auto p-2">
        </div>
        <div class="flex-1 p-2">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="mb-2 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
    </div>
    </div>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
