<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-8 text-center text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
    @endif
    <div class="bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
      <div class="flex flex-wrap items-stretch">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/3 border-b sm:border-r border-(--b-text)/20">
          <div class="py-12 lg:py-20 px-8">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
