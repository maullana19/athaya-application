@extends('layouts.admin')

@section('title', 'Admin | Profil Edit')

@section('content')
    <h2 class="font-semibold text-theme-xl text-gray-800 leading-tight ">
        Profiles
    </h2>

    <div class="p-6 ">
        <div class="w-full mx-auto sm:px-6 lg:px-8 space-y-6 border bg-white rounded-lg">
            <div class="p-4 sm:p-8 bg-white sm:rounded-lg">
                <div class="max-w-xl">
                    @include('administrator.profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('administrator.profile.partials.update-password-form')
                </div>
            </div>

            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('administrator.profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
@endsection
