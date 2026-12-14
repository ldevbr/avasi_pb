<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-12 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <ul class="mb-20 flex flex-wrap justify-center">
      <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</li>
      @if ($elements['secondary_button'])
      <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary border-transparent'])</li>
      @endif
      @if ($elements['link'])
      <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary border-transparent'])</li>
      @endif
      @if ($elements['link_2'])
      <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary border-transparent'])</li>
      @endif
      @if ($elements['link_3'])
      <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary border-transparent'])</li>
      @endif
    </ul>
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
    @endforeach
    @endif
    </div>
</div>
