<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-heading) font-bold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="my-8 mb-20 text-6xl lg:text-7xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-12 font-bold'])
    </div>
  </div>
</div>
