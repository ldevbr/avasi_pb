<div class="pb-container max-w-3xl">
    @include('page-builder.partials.heading', ['align' => 'left'])
    <dl class="mt-12 space-y-10">
        @foreach ($data['questions'] as $question)
            <div>
                <dt class="pb-heading">{{ $question['question'] }}</dt>
                <dd class="mt-3 leading-relaxed whitespace-pre-line">{{ $question['answer'] }}</dd>
            </div>
        @endforeach
    </dl>
    @if ($elements['button'])
        @include('page-builder.partials.actions', ['class' => 'mt-12'])
    @endif
</div>
