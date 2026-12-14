<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 text-center rounded-3xl">
      <div class="md:max-w-lg mx-auto">
        <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="mb-10 text-(--b-accent)">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <div class="flex flex-wrap justify-center -m-2 mb-4">
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full'])</div>
        </div>
        </div>
    </div>
  </div>
</div>
