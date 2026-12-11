<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 text-center rounded-3xl">
      <div class="md:max-w-lg mx-auto">
        <h2 class="font-heading mb-6 text-4xl md:text-5xl text-(--b-button-text) font-black tracking-tight">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="mb-10 text-xl text-(--b-button-text) font-bold">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <div class="flex flex-wrap justify-center -m-2 mb-4">
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
        </div>
        </div>
    </div>
  </div>
</div>
