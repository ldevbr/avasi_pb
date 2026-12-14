<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto text-center mb-16">
      <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <div class="pb-card p-10 bg-(--b-accent) transform hover:-translate-y-2 transition duration-500">
          <h4 class="pb-heading mb-6 text-(--b-button-text)">{{ $item['name'] }}</h4>
          <h3 class="pb-price mb-4 text-(--b-button-text)">{{ $item['price'] }}</h3>
          <p class="mb-8 text-(--b-button-text)">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
