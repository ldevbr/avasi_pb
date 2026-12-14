<div class="p-8 overflow-x-clip">
  <div class="flex flex-wrap items-center -m-2">
    <div class="w-full md:w-1/2 p-2">
      <div class="flex flex-wrap items-center -m-2">
        <div class="w-auto p-2">
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="flex-1 p-2">
          <h2 class="text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        </div>
        @endif
      </div>
    </div>
    </div>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
