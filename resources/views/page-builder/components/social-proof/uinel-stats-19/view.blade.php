<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="relative rounded-4xl">
      <div class="px-4 pb-12">
        <div class="pb-card relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) shadow-2xl">
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="flex flex-wrap justify-center mb-10">
            <p class="text-sm">{{ $data['extra_text'] }}</p>
          </div>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <div class="flex flex-wrap justify-center -mx-1 mb-10">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-auto p-1">
              <div class="py-1 px-5 text-(--b-accent) border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $item['text'] }}</div>
            </div>
            @endforeach
            </div>
          @endif
          <div class="w-full sm:mx-auto sm:w-80">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
        </div>
        @if ($elements['note'] && filled($data['note']))
        <p class="mb-5 text-center text-(--b-text)">{{ $data['note'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center">
          @foreach ($data['logos'] as $item)
          <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </span>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
