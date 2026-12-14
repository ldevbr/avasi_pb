<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="px-4 rounded-4xl">
    <div class="flex flex-col justify-center items-center h-full">
      <h1 class="pb-title pb-container mb-20 text-center text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="pb-card bg-(--b-accent) p-6 md:p-12">
        <p class="pb-lead text-(--b-button-text) text-center">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
