<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-md">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-8">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-md mx-auto md:mr-0">
          <div class="flex flex-wrap -m-10">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/2 p-10">
              <h3 class="pb-stat mb-2 inline-block text-(--b-heading)">{{ $item['value'] }}</h3>
              <p>{{ $item['label'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
