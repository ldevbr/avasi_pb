<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-24 max-w-2xl mx-auto text-center">
      <h2 class="font-heading text-5xl md:text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md mx-auto">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="inline-block mb-8 px-3 py-1.5 text-sm text-(--b-background) uppercase tracking-tight font-semibold bg-(--b-heading) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif{{ $data['subtitle'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-6 text-3xl font-semibold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-6 text-xl tracking-tight">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="tracking-tight">{{ $data['extra_text_3'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-1 rounded-2xl transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-1 rounded-2xl transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
