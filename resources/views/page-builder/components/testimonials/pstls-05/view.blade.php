<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="container px-4 mx-auto relative">
    <div class="max-w-xl mx-auto mb-12 text-center">
      <h2 class="text-4xl md:text-5xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="max-w-xs mx-auto py-8 px-6 lg:px-10 hover:bg-(--b-accent)/10 transition duration-200">
          <p class="text-xl font-heading mb-2">{{ $item['name'] }}</p><span class="text-(--b-text)">{{ $item['role'] }}</span>
          <p class="leading-8 text-(--b-text) mt-6">{{ $item['quote'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="max-w-xs mx-auto py-8 px-6 lg:px-10 hover:bg-(--b-accent)/10 transition duration-200">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="text-xl font-heading mb-2">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="text-(--b-text)">{{ $data['extra_text'] }}</span>
          @endif
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex items-center">@foreach ($data['logos'] as $item)
<span class="inline-block mr-2">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span>
@endforeach</div>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
