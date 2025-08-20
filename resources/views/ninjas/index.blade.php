<x-layout>
    <h1 >Welcome to Ninja Page</h1>
    <ul>
        @foreach($ninjas as $ninja)
            <li>
                <x-card href="/ninjas/{{ $ninja['id'] }}" :highlight="$ninja['age'] > 25">
                    <h3 >{{ $ninja['name'] }}</h3>
                </x-card>
            </li>
        @endforeach
    </ul>
</x-layout>
