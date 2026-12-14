<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="text-center mb-14">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      <div class="flex items-center justify-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead">{{ $data['subtitle'] }}</span>
        @endif
        <div class="inline-flex w-16 h-10 mx-4 px-px items-center bg-(--b-background) border-3 border-(--b-accent) rounded-full shadow-sm">
            <span class="w-7 h-7 rounded-full"></span>
            <span class="w-7 h-7 rounded-full"></span>
        </div>
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span>{{ $data['extra_text'] }}</span>
        @endif
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="pb-card flex flex-col h-full bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="flex flex-wrap justify-between items-center px-6 lg:px-12 py-12 border-b-3 border-(--b-accent)">
            <div class="mb-4 w-full sm:w-1/2 sm:mb-0">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h2 class="text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p>{{ $data['extra_text_3'] }}</p>
              @endif
            </div>
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <div class="flex w-full sm:w-auto items-start">{{ $data['extra_text_4'] }}</div>
            @endif
          </div>
          @if ($elements['items'] && filled($data['items']))
          <div class="mb-auto py-12 px-6 lg:px-12">
            @foreach ($data['items'] as $item)
            <div class="flex mb-4 items-center">
              <span>{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
          <div class="py-10 px-6 lg:px-12 border-t-3 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full shadow-sm'])</div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="pb-card flex flex-col h-full bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="flex flex-wrap justify-between items-center px-6 lg:px-12 py-12 border-b-3 border-(--b-accent)">
            <div class="mb-4 w-full sm:w-1/2 sm:mb-0">
              @if ($elements['note'] && filled($data['note']))
              <h2 class="text-(--b-heading)">{{ $data['note'] }}</h2>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <p>{{ $data['extra_text_5'] }}</p>
              @endif
            </div>
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="flex w-full sm:w-auto items-start">{{ $data['extra_text_6'] }}</div>
            @endif
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <div class="mb-auto py-12 px-6 lg:px-12">
            @foreach ($data['items_2'] as $item)
            <div class="flex mb-4 items-center">
              <span>{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
          @if ($elements['secondary_button'])
          <div class="py-10 px-6 lg:px-12 border-t-3 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full shadow-sm'])</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
