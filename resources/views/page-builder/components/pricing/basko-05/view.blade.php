<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-16">
      <h2 class="font-heading mb-8 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <div class="p-10 bg-(--b-accent) rounded-lg transform hover:-translate-y-2 transition duration-500">
          <h4 class="mb-6 text-xl text-(--b-button-text) font-semibold tracking-tight">{{ $item['name'] }}</h4>
          <h3 class="mb-4 text-(--b-button-text)">{{ $item['price'] }}</h3>
          <p class="mb-8 text-xl text-(--b-button-text) tracking-tight">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
