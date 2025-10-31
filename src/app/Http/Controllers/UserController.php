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
        return view('users.profile', compact('user', 'addresses'));
    }

    //update name
    public function updateName(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'changeName' => 'required|min:8'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Nama harus di isi, minimal 8 karakter');
        }

        //if user doesnt match with user in request
        $userId = auth()->user()->id;
        if ($request->idUser != $userId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk merubah nama ini!!!');
        }

        $userUpdate = User::find($request->idUser);
        $userUpdate->full_name = $request->changeName;
        $userUpdate->save();

        return redirect()->back()->with('success', 'Nama berhasil di ubah!');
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

    public function updateEmailByUserId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'updateEmail' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Email harus di isi!');
        }

        $userId = auth()->user()->id;
        if ($request->idUser != $userId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk merubah nama ini!!!');
        }

        $userUpdate = User::find($request->idUser);
        $userUpdate->email = $request->updateEmail;
        $userUpdate->save();

        return redirect()->back()->with('success', 'Email berhasil di ubah!');
    }

    public function addPhoneByUserId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'addPhone' => 'required|min:12|numeric',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Harus Angka. Minimal 10 Karakter');
        }

        $userId = auth()->user()->id;
        if ($request->idUser != $userId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk merubah nama ini!!!');
        }

        $userUpdate = User::find($request->idUser);
        $userUpdate->phone = $request->addPhone;
        $userUpdate->save();

        return redirect()->back()->with('success', 'Nomor handphone berhasil di tambah!');
    }

    public function updatePhoneByUserId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'updatePhone' => 'required|min:12|numeric',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Harus Angka. Minimal 10 Karakter');
        }

        $userId = auth()->user()->id;
        if ($request->idUser != $userId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk merubah nama ini!!!');
        }

        $userUpdate = User::find($request->idUser);
        $userUpdate->phone = $request->updatePhone;
        $userUpdate->save();

        return redirect()->back()->with('success', 'Nomor handphone berhasil di ubah!');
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

    //update address
    public function updateAddressById(Request $request, $id)
    {
        $address = Address::find($id);
        try {

            $validated = $request->validate([
                'label'          => 'required|string|max:255',
                'recipient_name' => 'required|string|max:255',
                'phone'          => 'required|numeric|min_digits:10',
                'address'        => 'required|string',
                'city'           => 'required|string',
                'province'       => 'required|string',
                'postal_code'    => 'required|string|min:5|max:10',
            ], [
                // Custom messages
                'recipient_name.required' => 'Nama penerima wajib diisi.',
                'phone.required'          => 'Nomor telepon wajib diisi.',
                'phone.numeric'           => 'Nomor telepon harus berupa angka.',
                'phone.min_digits'        => 'Nomor telepon minimal 10 angka.',
                'address.required'        => 'Alamat wajib diisi.',
                'city.required'           => 'Kota wajib diisi.',
                'province.required'       => 'Provinsi wajib diisi.',
                'postal_code.required'    => 'Kode pos wajib diisi.',
                'postal_code.min'         => 'Kode pos minimal 5 karakter.',
            ]);

            $address->update($validated);

            return redirect()->back()->with('success', 'Alamat berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first();
            return redirect()->back()->with('error', $firstError);
        }
    }

    // delete address by id.
    public function deleteById($id)
    {
        try {
            $user = auth()->user();
            $address = Address::find($id);

            if (!$address) {
                return redirect()->back()->with('error', 'Alamat tidak ditemukan');
            }
            if ($user->id != $address->user_id) {
                return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus alamat ini.');
            }

            $address->delete();
            return redirect()->back()->with('success', 'Alamat berhasil dihapus');
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus alamat: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada server.'
            ], 500);
        }
    }
}
