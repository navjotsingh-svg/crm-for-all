<x-app-layout>
<h2>FAQs – {{ $bot->name }}</h2>

<a href="{{ route('bots.faqs.create',$bot) }}">+ Add FAQ</a>

@foreach($faqs as $faq)
<div>
    <b>{{ $faq->question }}</b>
    <p>{{ $faq->answer }}</p>

    <a href="{{ route('bots.faqs.edit',[$bot,$faq]) }}">Edit</a>

    <form method="POST" action="{{ route('bots.faqs.destroy',[$bot,$faq]) }}">
        @csrf @method('DELETE')
        <button>Delete</button>
    </form>
</div>
@endforeach
</x-app-layout>
