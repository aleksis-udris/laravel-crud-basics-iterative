<x-layout>
    <x-slot:title>
        Create new product
    </x-slot>

    @if ($errors->any())
        <div class="error-message">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products/store') }}" method="post">
        @csrf
        @method('POST')

        <input type="text" name="name" placeholder="Product name">
        <input type="number" name="quantity" placeholder="Quantity">
        <textarea name="description" placeholder="Product description"></textarea>
        <input type="submit" value="Submit">
    </form>
</x-layout>
