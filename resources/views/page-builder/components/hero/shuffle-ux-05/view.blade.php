<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative mb-48 lg:mb-64">
      <div class="max-w-2xl mb-16 mx-auto text-center">
        <h2 class="mb-8 text-4xl lg:text-5xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-8 text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full lg:w-auto py-3 px-6 mb-3 lg:mb-0 lg:mr-3 font-semibold border'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full lg:w-auto py-3 px-6 font-bold border'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative max-w-3xl mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 left-0 mx-auto w-full h-64 lg:h-96 rounded-xl object-cover', 'placeholderClass' => 'absolute top-0 left-0 mx-auto w-full h-64 lg:h-96 rounded-xl object-cover'])
      </div>
      @endif
    </div>
  </div>
</div>
