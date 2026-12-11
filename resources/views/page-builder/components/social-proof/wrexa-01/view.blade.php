<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="sm:flex mb-32 sm:mb-40 lg:mb-64">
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
    <div class="2xl:ml-14 max-w-md md:max-w-lg lg:pb-52">
      <h2 class="font-heading text-4xl sm:text-5xl md:text-6xl mb-14 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['note'] && filled($data['note']))
      <p class="max-w-sm text-(--b-heading) font-light mb-20">{{ $data['note'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
    </div>
  </div>
</div>
