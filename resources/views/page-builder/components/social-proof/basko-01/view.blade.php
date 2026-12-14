<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl text-center mx-auto mb-20">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-2xl mx-auto mb-16">
      <div class="flex flex-wrap justify-center -m-5">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-5">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
    @endif
  </div>
</div>
