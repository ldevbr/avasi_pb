<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-xl font-extrabold leading-8 mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full xl:w-1/3 px-4 mb-12 xl:mb-0">
        <div class="max-w-md mx-auto px-6 py-12 md:p-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
          <div class="text-center mb-12">
            <span class="block text-lg font-extrabold text-(--b-accent) leading-7">{{ $item['name'] }}</span>
            <h2 class="text-2xl font-extrabold mb-6 text-(--b-heading)">{{ $item['text'] }}</h2>
            <div class="flex justify-center items-start mb-2">{{ $item['price'] }}</div>
            <p class="text-lg font-extrabold leading-7">{{ $item['period'] }}</p>
          </div>
          <div class="flex mb-4 items-start">
            <span class="text-lg font-extrabold">{{ $item['extra_text'] }}</span>
          </div>
          <div class="flex mb-4 items-start">
            <span class="text-lg font-extrabold">{{ $item['extra_text_2'] }}</span>
          </div>
          <div class="flex mb-8 items-start">
            <span class="text-lg font-extrabold">{{ $item['extra_text_3'] }}</span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block w-full py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
