<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="sm:flex mb-32">
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block w-full sm:w-auto sm:mr-24 md:mr-40 mb-2 sm:mb-0'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block w-full sm:w-auto sm:mr-auto mb-2 sm:mb-0'])
      @endif
      @if ($elements['link_3'])
      @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block w-full sm:w-auto'])
      @endif
    </div>
    <div class="max-w-5xl mx-auto text-center">
      <h2 class="font-heading text-4xl md:text-5xl xl:text-6xl mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['note'] && filled($data['note']))
      <p class="text-(--b-heading) font-light">{{ $data['note'] }}</p>
      @endif
    </div>
  </div>
</div>
