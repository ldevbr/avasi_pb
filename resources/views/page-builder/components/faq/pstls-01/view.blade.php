<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4 mb-16">
        @foreach ($data['questions'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8">
          <div class="py-12 px-6 md:p-20 bg-(--b-background)">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mb-6 w-full aspect-[4/3] max-h-[40rem]'])
            <h5 class="pb-heading mb-6 text-(--b-heading)">{{ $item['question'] }}</h5>
            <p class="text-(--b-text)">{{ $item['answer'] }}</p>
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
</div>
