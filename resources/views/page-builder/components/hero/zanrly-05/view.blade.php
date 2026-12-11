<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-center -m-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/3 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover rounded-3xl', 'placeholderClass' => 'w-full object-cover rounded-3xl aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full md:flex-1 p-4">
        <div class="relative flex flex-col justify-center items-center p-8 h-full text-center bg-(--b-background) overflow-hidden rounded-3xl">
          <div class="relative max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-3 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading mb-6 text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-8 text-xl text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center -m-2">
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
