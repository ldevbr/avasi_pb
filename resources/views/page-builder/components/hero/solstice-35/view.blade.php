<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h1 class="mt-12 mb-6 text-center text-5xl lg:text-7xl text-(--b-heading) font-bold font-heading max-w-2xl mx-auto">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-heading) text-lg text-center mb-10 max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center mb-14">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto h-16 inline-flex items-center justify-center text-center py-4 px-6 border shadow-sm text-sm font-semibold'])</div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
    @endif
  </div>
</div>
