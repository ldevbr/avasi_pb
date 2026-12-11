<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h1 class="text-4xl md:text-5xl lg:text-6xl mb-6 font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-5xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-16">
        @foreach ($data['questions'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8">
          <div class="py-12 px-6 md:p-20 bg-(--b-background)">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mb-6 w-full', 'placeholderClass' => 'block mb-6 w-full aspect-[4/3]'])
            <h5 class="mb-6 text-xl font-heading text-(--b-heading)">{{ $item['question'] }}</h5>
            <p class="leading-8 text-(--b-text)">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      <div class="text-center">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto mb-8 w-full', 'placeholderClass' => 'block mx-auto mb-8 w-full aspect-[4/3]'])
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h1 class="text-4xl md:text-5xl lg:text-6xl mb-8 font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h1>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="mb-8">{{ $data['extra_text_2'] }}</p>
        @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-3 px-8 text-center font-bold transform'])
      </div>
    </div>
  </div>
</div>
