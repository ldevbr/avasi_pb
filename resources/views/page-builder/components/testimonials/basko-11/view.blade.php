<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-24 max-w-2xl mx-auto text-center">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md mx-auto">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead inline-block mb-8 px-3 py-1.5 text-(--b-background) uppercase bg-(--b-heading) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif{{ $data['subtitle'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-6">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p>{{ $data['extra_text_3'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'transform hover:-translate-y-1 transition duration-500 pb-media w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
