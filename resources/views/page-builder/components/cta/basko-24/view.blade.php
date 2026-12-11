<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-xl">
          <h2 class="font-heading mb-5 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-9 text-xl text-(--b-heading) tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl md:ml-auto">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-7 text-3xl text-(--b-heading) font-semibold">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['note'] && filled($data['note']))
          <h4 class="mb-1 font-semibold text-(--b-heading) tracking-tight">{{ $data['note'] }}</h4>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="text-sm text-(--b-text) font-medium">{{ $data['extra_text_2'] }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
