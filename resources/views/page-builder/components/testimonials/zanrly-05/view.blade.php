<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 border border-(--b-text)/20 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="max-w-lg mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-2 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-12 text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-4">
          @foreach ($data['testimonials'] as $item)
          <div class="w-full md:w-1/3 p-4">
            <div class="flex flex-col justify-between px-8 pt-12 pb-8 h-full text-center bg-(--b-surface) border border-(--b-text)/20 rounded-3xl">
              <div class="flex-initial mb-8">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-6 mx-auto rounded-full', 'placeholderClass' => 'mb-6 mx-auto rounded-full size-10'])
                <p class="text-base text-(--b-text) font-bold">{{ $item['quote'] }}</p>
              </div>
              <div class="flex-initial">
                <h3 class="font-heading text-2xl text-(--b-heading) font-black">{{ $item['name'] }}</h3>
                <p class="text-sm text-(--b-text) font-bold">{{ $item['role'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
