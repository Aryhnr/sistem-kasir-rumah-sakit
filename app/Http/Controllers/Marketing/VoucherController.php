<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Http\Requests\VoucherRequest;
use App\Services\VoucherService;
use App\Models\Insurance;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    protected $voucherService;

    public function __construct(VoucherService $voucherService)
    {
        $this->voucherService = $voucherService;
    }

    public function index()
    {
        $vouchers = $this->voucherService->getAllVouchers(10); 
        
        return view('marketing.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $insurances = Insurance::orderBy('name')->get();
        return view('marketing.vouchers.create', compact('insurances'));
    }

    public function store(VoucherRequest $request)
    {
        try {
            $this->voucherService->createVoucher($request->validated());
            return redirect()->route('marketing.vouchers.index')
                ->with('success', 'Voucher berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan voucher: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(int $id)
    {
        $voucher = $this->voucherService->getVoucherById($id);
        $insurances = Insurance::orderBy('name')->get();
        return view('marketing.vouchers.edit', compact('voucher', 'insurances'));
    }

    public function update(VoucherRequest $request, int $id)
    {
        try {
            $this->voucherService->updateVoucher($id, $request->validated());
            return redirect()->route('marketing.vouchers.index')
                ->with('success', 'Voucher berhasil diupdate');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate voucher: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->voucherService->deleteVoucher($id);
            return redirect()->route('marketing.vouchers.index')
                ->with('success', 'Voucher berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus voucher: ' . $e->getMessage());
        }
    }
}