<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="text-center mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="pb-card max-w-md mx-auto bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="px-6 pt-12 lg:px-12 pb-10 border-b-3 border-(--b-accent)">
            <h2 class="pb-heading mb-6 text-(--b-heading)">{{ $item['name'] }}</h2>
            <div class="pb-price flex items-start mb-6">{{ $item['price'] }}</div>
            <p class="mb-8">{{ $item['text'] }}</p>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full mb-4 shadow-sm'])@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary w-full shadow-sm'])
          </div>
          <div class="p-6 lg:px-12 pt-10 pb-12">
            <div class="flex mb-4 items-start">
              <span>{{ $item['extra_text'] }}</span>
            </div>
            <div class="flex mb-4 items-start">
              <span>{{ $item['extra_text_2'] }}</span>
            </div>
            <div class="flex mb-4 items-start">
              <span>{{ $item['extra_text_3'] }}</span>
            </div>
            <div class="flex items-start">
              <span>{{ $item['extra_text_4'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="pb-card max-w-md h-full mx-auto bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="px-6 pt-12 lg:px-12 pb-10 border-b-3 border-(--b-accent)">
            <div class="flex flex-wrap mb-6 items-center justify-between">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h2 class="text-(--b-heading)">{{ $data['extra_text'] }}</h2>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="text-sm pb-card inline-flex h-6 items-center justify-center px-2 text-(--b-accent) border border-(--b-accent) bg-(--b-accent)/10 uppercase">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="flex items-start mb-6">{{ $data['extra_text_3'] }}</div>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="mb-8">{{ $data['extra_text_4'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full mb-4 shadow-sm'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full shadow-sm'])
            @endif
          </div>
          @if ($elements['items'] && filled($data['items']))
          <div class="p-6 lg:px-12 pt-10 pb-12">
            @foreach ($data['items'] as $item)
            <div class="flex mb-4 items-start">
              <span>{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
