<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-8 text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="pb-card bg-(--b-background) border border-(--b-text)/20">
      <div class="flex flex-wrap items-stretch">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/3 border-b sm:border-r border-(--b-text)/20">
          <div class="py-12 lg:py-20 px-8">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
