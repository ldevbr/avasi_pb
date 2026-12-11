<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div>
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <div class="relative">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="text-center mb-8">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-24 h-24 mx-auto mb-6 rounded-full', 'placeholderClass' => 'w-24 h-24 mx-auto mb-6 rounded-full'])
        @endif
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h3 class="mb-2 text-xl md:text-2xl font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h3>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="text-lg text-(--b-text) font-medium">{{ $data['extra_text'] }}</span>
        @endif
      </div>
    </div>
    <div>
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <div class="relative">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['extra_text_2'] }}</span>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
          @endif
        </div>
      </div>
      <div class="text-center mb-8">
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-24 h-24 mx-auto mb-6 rounded-full', 'placeholderClass' => 'w-24 h-24 mx-auto mb-6 rounded-full'])
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <h3 class="mb-2 text-xl md:text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <span class="text-lg text-(--b-text) font-medium">{{ $data['extra_text_5'] }}</span>
        @endif
      </div>
    </div>
    <div>
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <div class="relative">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['extra_text_6'] }}</span>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter text-(--b-heading)">{{ $data['extra_text_7'] }}</h2>
          @endif
        </div>
      </div>
      <div class="text-center mb-8">
        @if ($elements['image_3'])
        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-24 h-24 mx-auto mb-6 rounded-full', 'placeholderClass' => 'w-24 h-24 mx-auto mb-6 rounded-full'])
        @endif
        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
        <h3 class="mb-2 text-xl md:text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
        @endif
        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
        <span class="text-lg text-(--b-text) font-medium">{{ $data['extra_text_9'] }}</span>
        @endif
      </div>
    </div>
    <div class="flex justify-center items-center gap-3">
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
    </div>
  </div>
</div>
