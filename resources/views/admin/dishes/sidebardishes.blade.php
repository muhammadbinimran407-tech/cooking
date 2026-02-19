@php use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.dishes-layout>
  <!-- Main Content -->
  <main class="flex-1 p-8 space-y-10">

    <!-- Top Bar -->
    <div class="flex justify-end">
      <a href="{{ route('ordersidebar') }}"
         class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition shadow">
        Add Dish
      </a>
    </div>

        
        @if (Session::has('success'))
            <div class="flex items-center justify-between mb-4 bg-green-100 p-4 rounded-lg">
                <h2 class="text-lg font-semibold text-slate-700">✅ {{ Session::get('success') }}</h2>
            </div>
        @endif

    <!-- Dish Table -->
    <div class="bg-white w-full rounded-2xl shadow-lg p-6">
      <h2 class="text-xl font-bold text-green-700 mb-4">🍽 Dishes List</h2>

      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-xl overflow-hidden">
          <thead class="bg-green-600 text-white">
            <tr>
              <th class="px-4 py-3 text-left text-sm font-semibold">#</th>

              <th class="px-4 py-3 text-left text-sm font-semibold">Dish Name</th>
              <th class="px-4 py-3 text-left text-sm font-semibold">Category</th>
              <th class="px-4 py-3 text-left text-sm font-semibold">Specialty</th>
              <th class="px-4 py-3 text-left text-sm font-semibold">Price</th>
              <th class="px-4 py-3 text-left text-sm font-semibold">Email</th>
               <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Description</th> 
              <th class="px-4 py-3 text-center text-sm font-semibold">Actions</th>
            </tr>
          </thead>
@if($khao->isNotEmpty())
 @foreach ($khao as $item)
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-green-50">
              <td class="px-4 py-3">{{ $item->id }}</td>
            <td class="px-4 py-3">
              @if ($item->cover_image)
              <div class="flex items-center">
                <img src="{{ asset('storage/'.$item->cover_image) }}" alt="{{ $item->name }}" class="w-16 h-16 object-cover rounded-lg">
              </div>
              @else
              <div class="flex items-center justify-center w-16 h-16 bg-gray-200 rounded-lg">
                <span class="text-gray-500">No Image</span>
              </div>
              @endif
            </td>
              <td class="px-4 py-3 font-medium">{{$item->name}}</td>
              <td class="px-4 py-3">{{$item->description}}</td>
              <td class="px-4 py-3">Rs {{$item->price}}</td>
              <td class="px-4 py-3">{{$item->email}}</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                  {{$item->available}}
                </span>
              </td>
              <td class="px-4 py-3">{{$item->bio}}</td>
              <td class="px-4 py-3">{{$item->specialty}}</td>
              <td class="px-4 py-3 text-center space-x-2">
                 <a href="{{ route('dashboard.edit', $item->id) }}"
  class="px-3 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition flex items-center gap-1">
  
  <!-- Eye Icon -->
  <svg xmlns="http://www.w3.org/2000/svg" 
       fill="none" 
       viewBox="0 0 24 24" 
       stroke-width="1.8" 
       stroke="currentColor" 
       class="w-5 h-5">
    <path stroke-linecap="round" stroke-linejoin="round"
      d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.36 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.64 19.5 12 19.5s-8.577-3.01-9.964-7.178z" />
    <path stroke-linecap="round" stroke-linejoin="round"
      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
  </svg>

</a>

    <button class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
      Delete
    </button>

    <button class="px-3 py-1 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
      EMC
    </button>

              </td>
            </tr>
            @endforeach
            @else
            <p>No data to show</p>
            @endif

          </tbody>

        </table>
      </div>
    </div>

  </main>
</x-layouts.dishes-layout>
