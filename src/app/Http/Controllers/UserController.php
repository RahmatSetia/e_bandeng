<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAddresses as Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();
        $addresses = Address::where('user_id', $user->id)->get();
        // dd($address);
        return view('users.profile', compact('user', 'addresses'));
    }

    //update password
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect('')->back()->withErrors($validator)->withInput();
        }

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini salah.'])->withInput();
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }

    //add address
    public function addAddress(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'address' => 'required|string|max:500',
        ]);

        $user = auth()->user();

        Address::create([
            'user_id' => $user->id,
            'label' => $request->label,
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'province' => $request->province,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Alamat baru berhasil ditambahkan.');
    }

    // delete address
    public function delAddressById(Request $request)
    {
        $addId = $request->address_id;
        try {
            $user = auth()->user();

            $address = Address::find($addId);

            //valid del address
            if (!$address) {
                return redirect()->back()->with('error', 'Alamat tidak ditemukan');
            }

            // Pastikan alamat milik user yang sedang login
            if ($user->id != $address->user_id) {
                return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus alamat ini.');
            }

            $address->delete();

            return redirect()->back()->with('success', 'Alamat berhasil dihapus');
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Gagal menghapus alamat: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada server.'
            ], 500);
        }
    }
}
