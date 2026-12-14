<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="border-t border-b border-(--b-accent)">
      <div class="pb-card max-w-2xl mx-auto bg-(--b-heading)/50 py-16 px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <h2 class="pb-eyebrow text-(--b-background) text-center mb-6">{{ $data['badge'] }}</h2>
        @endif
        <h1 class="pb-title text-(--b-background) text-center mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-background) text-center">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
