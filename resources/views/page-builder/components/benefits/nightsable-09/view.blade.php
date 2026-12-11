<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-12 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <ul class="mb-20 flex flex-wrap justify-center">
      <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-5 font-medium tracking-tighter border'])</li>
      @if ($elements['secondary_button'])
      <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-5 py-5 font-medium tracking-tighter border border-transparent'])</li>
      @endif
      @if ($elements['link'])
      <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block px-5 py-5 font-medium tracking-tighter border border-transparent'])</li>
      @endif
      @if ($elements['link_2'])
      <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block px-5 py-5 font-medium tracking-tighter border border-transparent'])</li>
      @endif
      @if ($elements['link_3'])
      <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block px-5 py-5 font-medium tracking-tighter border border-transparent'])</li>
      @endif
    </ul>
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
    @endforeach
    @endif
    </div>
</div>
