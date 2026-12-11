<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block text-xs py-1 px-3 bg-(--b-accent) text-(--b-button-text) font-semibold rounded-xl">{{ $data['badge'] }}</span>
      @endif
      <h2 class="my-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-sm md:text-base text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mt-10">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-4 px-8 text-xs font-semibold leading-none border'])</div>
    </div>
  </div>
</div>
