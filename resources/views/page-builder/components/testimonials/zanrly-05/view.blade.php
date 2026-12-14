<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-8 border border-(--b-text)/20">
      <div class="pb-container">
        <div class="max-w-lg mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block mb-2 text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-4">
          @foreach ($data['testimonials'] as $item)
          <div class="w-full md:w-1/3 p-4">
            <div class="pb-card flex flex-col justify-between px-8 pt-12 pb-8 h-full text-center bg-(--b-surface) border border-(--b-text)/20">
              <div class="flex-initial mb-8">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-6 mx-auto rounded-full size-12'])
                <p class="pb-quote text-(--b-text)">{{ $item['quote'] }}</p>
              </div>
              <div class="flex-initial">
                <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
