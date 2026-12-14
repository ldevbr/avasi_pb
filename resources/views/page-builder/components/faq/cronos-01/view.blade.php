<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="pb-eyebrow bg-(--b-accent)/10 inline-block px-2 py-1">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="pb-title text-center mx-auto mb-8 max-w-md lg:max-w-xl text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text) max-w-lg mx-auto text-center mb-8">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center mb-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link w-full sm:w-auto py-4 text-center px-14'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link w-full sm:w-auto py-4 text-center px-14'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link w-full sm:w-auto py-4 text-center px-14'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link w-full sm:w-auto py-4 text-center px-14'])
            @endif
        </div>
        <div class="max-w-3xl mx-auto">
            <ul>
                @foreach ($data['questions'] as $item)
                <li class="mb-8 px-6 pb-8 border-b border-(--b-text)/20">
                    <div class="flex justify-between items-center w-full">
                      <h6 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h6>
                      <span class="transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="currentColor"></path>
                        </svg>
                      </span>
                    </div>
                    <div class="transition-all duration-500">
                        <p class="text-(--b-text) mt-6">{{ $item['answer'] }}</p>
                    </div>
                </li>
                @endforeach
                </ul>
        </div>
    </div>
</div>
