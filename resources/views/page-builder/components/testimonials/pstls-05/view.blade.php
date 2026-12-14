<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative">
    <div class="max-w-xl mx-auto mb-12 text-center">
      <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="max-w-xs mx-auto py-8 px-6 lg:px-10 hover:bg-(--b-accent)/10 transition duration-200">
          <p class="pb-heading mb-2">{{ $item['name'] }}</p><span class="text-(--b-text)">{{ $item['role'] }}</span>
          <p class="pb-quote text-(--b-text) mt-6">{{ $item['quote'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="max-w-xs mx-auto py-8 px-6 lg:px-10 hover:bg-(--b-accent)/10 transition duration-200">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-2">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="text-(--b-text)">{{ $data['extra_text'] }}</span>
          @endif
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex items-center">@foreach ($data['logos'] as $item)
<span class="inline-block mr-2">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</span>
@endforeach</div>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
