<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto relative z-10">
    <div class="px-6 md:p-20">
      <div class="max-w-md lg:max-w-2xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-(--b-text) uppercase">{{ $data['badge'] }}</span>
        @endif
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) mt-2 mb-6">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="leading-8 text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -mx-2 -mb-2 justify-center items-center">
          <div class="w-full md:w-auto px-2 mb-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full md:w-auto py-3 px-8 text-center font-bold'])</div>
          @if ($elements['secondary_button'])
          <div class="w-full md:w-auto px-2 mb-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block w-full md:w-auto py-3 px-2 md:px-8 text-center bg-transparent font-bold border'])</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
