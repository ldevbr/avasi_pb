<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container text-center relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead max-w-4xl mx-auto mb-12">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto shadow-sm'])
  </div>
</div>
