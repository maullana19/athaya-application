<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dataCategory = Category::all();
        $dataService = Service::when($search, function ($query, $search) {
            $query->where('name_service', 'like', "%{$search}%")
                ->orWhere('price', 'like', "%{$search}%");
        })->paginate(10);


        return view('administrator.service.show', compact(
            'dataService',
            'dataCategory',
            'search',
        ));
    }

    public function store(Request $request)
    {
        [$start, $end] = explode(' - ', $request->date_range);

        $startDate = Carbon::parse(trim($start))->format('Y-m-d');
        $endDate   = Carbon::parse(trim($end))->format('Y-m-d');


        $request->validate([
            'name_service' => 'required|string',
            'price' => 'required|numeric',
            'categories_id' => 'required|string',
            'date_range' => 'required|string',
            'is_active' => 'required|string',
        ]);

        Service::create([
            'name_service' => $request->name_service,
            'price' => $request->price,
            'categories_id' => $request->categories_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.service.show')->with('success', 'Layanan pembayaran Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        [$start, $end] = explode(' - ', $request->date_range);

        $startDate = \Carbon\Carbon::parse(trim($start))->format('Y-m-d');
        $endDate   = \Carbon\Carbon::parse(trim($end))->format('Y-m-d');

        $request->validate([
            'name_service' => 'required|string',
            'price' => 'required|numeric',
            'categories_id' => 'required|string',
            'date_range' => 'required|string',
            'is_active' => 'required|string',
        ]);

        $service = Service::findOrFail($id);

        $service->update([
            'name_service' => $request->name_service,
            'price' => $request->price,
            'categories_id' => $request->categories_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.service.show')->with('success', 'Layanan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.service.show')->with('success', 'Layanan berhasil dihapus!.');
    }
}
