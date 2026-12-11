<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-3 mx-auto">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-bold text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="my-10 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="max-w-md mx-auto">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-20 text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mb-4 sm:mb-0 sm:mr-4 py-4 px-12 font-bold'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block py-4 px-12 font-bold border'])
        @endif
      </div>
    </div>
  </div>
</div>
