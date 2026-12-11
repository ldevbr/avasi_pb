<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="rounded-4xl">
      <div class="md:max-w-2xl mx-auto text-center px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
        @endif
        <h2 class="font-heading mb-6 text-5xl text-(--b-heading) tracking-5xl">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-12 text-(--b-text) max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-14 py-4 font-medium tracking-2xl border-2'])
      </div>
    </div>
  </div>
</div>
