<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto text-center relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="max-w-4xl mx-auto text-xl font-extrabold leading-8 mb-12">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto py-4 px-6 leading-6 text-lg font-extrabold border-3 shadow-sm'])
  </div>
</div>
