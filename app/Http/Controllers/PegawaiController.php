<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends BaseCrudController
{
    // Model yang dipakai
    protected $modelClass = Pegawai::class;

    // Folder view (resources/views/guru/)
    protected $viewPath = 'pegawai';

    // Prefix route, misal route('guru.index')
    protected $routePrefix = 'pegawai';

    /**
     * Validasi request untuk create/update
     */
    protected function validateRequest(Request $request, $action = 'store', $id = null)
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|unique:pegawais,email' . ($id ? ',' . $id : ''),
        ]);
    }
}