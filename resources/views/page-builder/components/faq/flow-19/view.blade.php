<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="text-center mb-20">
                <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="max-w-2xl mx-auto">
                @foreach ($data['questions'] as $item)
                <div class="pt-6 pr-4 border-t-2 border-(--b-accent) mb-14">
                    <h5 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h5>
                    <p class="text-(--b-text)">{{ $item['answer'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
    </div>
