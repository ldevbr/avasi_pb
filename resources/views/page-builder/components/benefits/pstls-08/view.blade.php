<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto mb-10 text-center">
      <h2 class="text-5xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-10">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-10">
        <div class="max-w-xs mx-auto text-center">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-8 w-full', 'placeholderClass' => 'block mx-auto mb-8 w-full aspect-[4/3]'])
          <h5 class="text-xl font-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h5>
          <p class="leading-8 text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-10">
        <div class="max-w-xs mx-auto text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h5 class="text-xl font-heading mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="leading-8 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
