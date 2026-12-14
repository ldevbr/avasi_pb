<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-12">
      <div class="lg:w-1/3 lg:pr-16 mb-2 lg:mb-8">
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="text-sm lg:text-base lg:w-1/3">
        <p class="leading-loose text-(--b-text)">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead">{{ $data['subtitle'] }}</span>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
        </p>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <h4 class="pb-heading mb-2 md:mb-4 text-(--b-heading)">{{ $item['question'] }}</h4>
        <p class="text-sm text-(--b-text)">{{ $item['answer'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
