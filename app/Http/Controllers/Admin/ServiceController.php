<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Services\StoreServiceRequest;
use App\Http\Requests\Admin\Services\UpdateServiceRequest;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Service;

class ServiceController extends Controller
{

    public function index()
    {
        $dataCategory = Category::all();
        $dataService = Service::all();

        return view('administrator.service.index', compact('dataService', 'dataCategory',));
    }


    public function create()
    {
        //
    }


    public function store(StoreServiceRequest $request)
    {
        Service::create($request->validated());

        return back()->with('toast', [
            'variant' => 'success',
            'title' => 'Sukses',
            'message' => 'Data pembayaran layanan berhasil ditambahkan.',
        ]);
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(UpdateServiceRequest $request, Service $service)
    {
        try {
            $data = $request->validated();

            $service->update($data);

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data pembayaran berhasil diupdate!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data pembayaran gagal terupdate!',
            ]);
        }
    }


    public function destroy(Service $service)
    {
        try {
            $service->delete();

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data layanan pembayaran berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Sukses',
                'message' => 'Data pembayaran gagal dihapus',
            ]);
        }
    }
}
