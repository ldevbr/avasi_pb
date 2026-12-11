<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <div class="px-9 py-10 h-full bg-gradient-radial-dark border border-(--b-text)/30 rounded-3xl">
          <h3 class="mb-6 text-2xl text-(--b-heading) tracking-tighter leading-tight">{{ $item['quote'] }}</h3>
          <div class="flex flex-wrap -m-3">
            <div class="w-auto p-3">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
            </div>
            <div class="flex-1 p-3">
              <h4 class="text-(--b-heading) font-medium tracking-tighter">{{ $item['name'] }}</h4>
              <span class="inline-block text-sm text-(--b-heading)">{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
