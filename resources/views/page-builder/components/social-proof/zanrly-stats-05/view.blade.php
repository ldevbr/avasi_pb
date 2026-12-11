<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/2 p-4">
        <div class="p-8 h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
          <h2 class="font-heading mb-6 text-5xl md:text-6xl text-(--b-accent) font-black tracking-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="font-heading mb-2 text-xl text-(--b-heading) font-bold">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text) font-bold">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-4">
        <div class="p-8 h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h2 class="font-heading mb-6 text-5xl md:text-6xl text-(--b-accent) font-black tracking-tight">{{ $data['extra_text_2'] }}</h2>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="font-heading mb-2 text-xl text-(--b-heading) font-bold">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-text) font-bold">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-4">
        <div class="p-8 h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h2 class="font-heading mb-6 text-5xl md:text-6xl text-(--b-accent) font-black tracking-tight">{{ $data['extra_text_5'] }}</h2>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <h3 class="font-heading mb-2 text-xl text-(--b-heading) font-bold">{{ $data['extra_text_6'] }}</h3>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <p class="text-(--b-text) font-bold">{{ $data['extra_text_7'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-4">
        <div class="p-8 h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <h2 class="font-heading mb-6 text-5xl md:text-6xl text-(--b-accent) font-black tracking-tight">{{ $data['extra_text_8'] }}</h2>
          @endif
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <h3 class="font-heading mb-2 text-xl text-(--b-heading) font-bold">{{ $data['extra_text_9'] }}</h3>
          @endif
          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
          <p class="text-(--b-text) font-bold">{{ $data['extra_text_10'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
