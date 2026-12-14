<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="pb-container mb-20">
      @foreach ($data['questions'] as $item)
      <div class="px-6 md:px-12 py-8 border-b border-(--b-text)/20">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full md:w-auto px-4 mb-2 md:mb-0">
            <span>
            </span>
          </div>
          <div class="w-full md:w-5/6 px-4">
            <h5 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h5>
            <div class="duration-500">
                <p class="mt-4 max-w-4xl">{{ $item['answer'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto mb-8 w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <h1 class="mb-8 text-(--b-heading)">{{ $data['extra_text'] }}</h1>
      @endif
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <p class="mb-8">{{ $data['extra_text_2'] }}</p>
      @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary transform'])
    </div>
  </div>
</div>
