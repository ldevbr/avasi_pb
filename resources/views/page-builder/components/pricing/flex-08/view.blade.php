<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h3 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="pb-card flex mb-12 mx-auto max-w-max border border-(--b-text)/20 overflow-hidden shadow-lg">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
        @endif
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="pb-card flex flex-col pt-8 pb-8 bg-(--b-surface) shadow-md hover:scale-105 transition duration-500">
          <div class="flex items-center justify-between px-8">
            <div>
              <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
            <div>
              <span class="relative -top-10 right-1 text-(--b-heading)">{{ $item['extra_text'] }}</span>
              <span class="text-6xl md:text-7xl text-(--b-heading) font-semibold tracking-tighter">{{ $loop->iteration }}</span>
              <span class="inline-block ml-1 text-(--b-text)">{{ $item['period'] }}</span>
            </div>
          </div>
          <div class="border-b border-(--b-text)/20"></div>
          <ul class="self-start px-8 pt-8 pb-16">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-4 text-(--b-text) font-medium">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          <div class="border-b border-(--b-text)/20"></div>
          <div class="px-8 pt-8">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full shadow-xs'])</div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
