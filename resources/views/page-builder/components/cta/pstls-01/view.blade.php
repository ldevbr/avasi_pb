<div class="relative overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="px-6 md:p-20">
      <div class="max-w-md lg:max-w-2xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-text)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading) mt-2 mb-6">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -mx-2 -mb-2 justify-center items-center">
          <div class="w-full md:w-auto px-2 mb-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-auto'])</div>
          @if ($elements['secondary_button'])
          <div class="w-full md:w-auto px-2 mb-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full md:w-auto bg-transparent'])</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
