<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) font-semibold uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-3xl mx-auto mb-10 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-4 md:mr-6 py-5 px-8 text-sm font-bold uppercase border-2 border-transparent'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto mb-2 py-5 px-8 text-sm font-bold uppercase border-2'])
      @endif
    </div>
  </div>
</div>
