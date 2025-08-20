<x-layout>
    <h1 >Welcome to Ninja Page</h1>

   <div class="bg-gray-200 p-4 rounded">
    <ul >
       <li>Name: {{ $ninja->name }}</li>
       <li>Age: {{ $ninja->age }}</li>
       <li>Skill: {{ $ninja->skill }}</li>
   </ul>
    <p><strong>Skill level:</strong> {{ $ninja->skill }}</p>
    <p><strong>About me:</strong></p>
    <p>{{ $ninja->bio }}</p>
  </div>
</x-layout>
