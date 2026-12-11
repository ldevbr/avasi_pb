<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-8 px-3 py-1.5 text-sm text-(--b-background) uppercase tracking-tight font-semibold bg-(--b-heading) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-xl">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-lg mx-auto md:mr-0 w-full overflow-hidden transform hover:-translate-x-2 rounded-xl shadow-2xl transition duration-500">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-80 w-full object-cover', 'placeholderClass' => 'h-80 w-full object-cover'])
          @endif
          <div class="px-10 py-9 bg-(--b-background)">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="mb-6 text-xl font-medium tracking-tight">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['note'] && filled($data['note']))
            <h3 class="text-xl font-semibold text-(--b-accent) tracking-tight">{{ $data['note'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-sm text-(--b-text) tracking-tight">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
