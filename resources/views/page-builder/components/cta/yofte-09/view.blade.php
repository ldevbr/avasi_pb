<div class="overflow-x-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative">
      <div class="relative text-center">
        <div class="inline-block px-4 relative mb-6">
          <h2 class="relative text-7xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-12 text-2xl font-bold font-heading text-(--b-heading) uppercase italic">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-5 px-8 uppercase'])
      </div>
    </div>
  </div>
</div>
