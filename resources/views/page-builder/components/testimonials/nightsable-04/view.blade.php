<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center md:max-w-4xl mx-auto">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-8 mx-auto w-full', 'placeholderClass' => 'mb-8 mx-auto w-full aspect-[4/3]'])
      @endif
      <h2 class="mb-8 text-3xl text-(--b-heading) tracking-tighter leading-normal">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="text-(--b-heading) font-medium tracking-tighter">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="inline-block text-sm text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
  </div>
</div>
