<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="rounded-4xl px-4">
    <div class="flex flex-col justify-center items-center h-full">
      <h1 class="mb-16 text-center text-6xl sm:text-9xl xl:text-9xl font-semibold max-w-lg xl:max-w-5xl mx-auto font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-center text-(--b-text) text-2xl font-semibold mb-16 tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
    </div>
  </div>
</div>
