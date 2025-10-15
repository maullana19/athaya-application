@extends('layouts.user')

@section('title', 'Tagihan')

@section('content-user')
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <x-users.ui.navigation-detail titleCenter="List tagihan" backUrl="{{ route('user.home.view') }}">

            </x-users.ui.navigation-detail>
        </div>

        @forelse ($billsUnpaid as $date => $bills)
            {{-- Header tanggal --}}
            <div class="flex items-center my-4">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="px-4 text-sm font-semibold text-gray-600 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                </span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>


            {{-- List tagihan pada tanggal tersebut --}}
            <div class="space-y-3 mt-2">
                @foreach ($bills as $bill)
                    <x-users.ui.collapsible-card :title="$bill->short_bill_id . ' - ' . $bill->status_label">
                        <x-users.ui.bill-card :bill="$bill" />
                    </x-users.ui.collapsible-card>
                @endforeach
            </div>
        @empty
            <div class="text-center py-10">

                <p class="text-gray-500 font-medium">Belum ada tagihan.</p>
            </div>
        @endforelse
    </div>


@endsection
