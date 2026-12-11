<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent)/10 inline-block px-2 py-1 text-xs font-bold">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-16 font-bold max-w-lg lg:max-w-3xl text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap justify-center -m-4 mb-16">
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <span class="py-14 px-8 w-full">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12ZM14.665 8C14.1428 5.03217 13.0819 3 12 3C10.9181 3 9.85717 5.03217 9.33498 8H14.665ZM3.93552 8H8.31375C8.65216 5.96286 9.24889 4.27723 10.028 3.21671C7.35208 3.81488 5.1259 5.60466 3.93552 8ZM8.1719 15H3.51212C3.18046 14.0617 3 13.0519 3 12C3 10.9481 3.18046 9.93834 3.51212 9H8.1719C8.05949 9.94765 8 10.9555 8 12C8 13.0445 8.05949 14.0524 8.1719 15ZM10.028 20.7833C7.35208 20.1851 5.1259 18.3953 3.93552 16H8.31375C8.65216 18.0371 9.24889 19.7228 10.028 20.7833ZM20.4879 15C20.8195 14.0617 21 13.0519 21 12C21 10.9481 20.8195 9.93834 20.4879 9H15.8281C15.9405 9.94765 16 10.9555 16 12C16 13.0445 15.9405 14.0524 15.8281 15H20.4879ZM15.6862 16H20.0645C18.8741 18.3953 16.6479 20.1851 13.972 20.7833C14.7511 19.7228 15.3478 18.0371 15.6862 16ZM9.1844 15H14.8156C14.934 14.0624 15 13.0528 15 12C15 10.9472 14.934 9.93761 14.8156 9H9.1844C9.06598 9.93761 9 10.9472 9 12C9 13.0528 9.06598 14.0624 9.1844 15ZM12 21C10.9181 21 9.85717 18.9678 9.33498 16H14.665C14.1428 18.9678 13.0819 21 12 21ZM13.972 3.21671C16.6479 3.81488 18.8741 5.60466 20.0645 8H15.6862C15.3478 5.96286 14.7511 4.27723 13.972 3.21671Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <h6 class="text-xl font-bold text-center mt-2 text-(--b-heading)">{{ $item['text'] }}</h6>
                </span>
            </div>
            @endforeach
            </div>
        @endif
        <div class="max-w-6xl mx-auto">
            <ul>
                @foreach ($data['questions'] as $item)
                <li class="mb-6 px-8 border border-(--b-text)/20">
                    <span class="py-16 flex justify-between items-center w-full">
                      <h6 class="text-xl font-bold text-(--b-heading)">{{ $item['question'] }}</h6>
                      <span class="transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="currentColor"></path>
                        </svg>
                      </span>
                    </span>
                    <div class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-(--b-text) max-w-2xl">{{ $item['answer'] }}</p>
                    </div>
                </li>
                @endforeach
                </ul>
        </div>
    </div>
</div>
