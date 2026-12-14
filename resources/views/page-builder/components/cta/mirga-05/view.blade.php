<div class="p-5 sm:p-10 overflow-x-clip">
    <div class="rounded-3xl">
      <div class="pb-container">
        <div class="flex flex-col justify-center items-center h-full">
          <h2 class="pb-title text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-center text-(--b-text) mb-12">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
        </div>
      </div>
    </div>
</div>
