<div class="p-5 sm:p-10 overflow-x-clip">
    <div class="rounded-3xl">
      <div class="container mx-auto px-4">
        <div class="flex flex-col justify-center items-center h-full">
          <h4 class="text-center text-6xl sm:text-8xl font-semibold mb-6 font-heading text-(--b-heading)">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-center text-(--b-text) text-lg font-medium mb-12 tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
        </div>
      </div>
    </div>
</div>
