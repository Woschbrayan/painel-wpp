<x-app-layout :title="__('Edit :name', ['name' => $user->name])">
    @include('users._form')
</x-app-layout>
