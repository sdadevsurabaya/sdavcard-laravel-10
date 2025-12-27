<?php

// app/Http/Controllers/Admin/VcardAdminController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVcardRequest;
use App\Http\Requests\UpdateVcardRequest;
use App\Models\Vcard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VcardAdminController extends Controller
{
    public function index(Request $req)
    {
        $q = $req->get('q');
        $vcards = Vcard::when($q, function($s) use($q){
                $s->where(function($w) use($q){
                    $w->where('full_name','like',"%$q%")
                      ->orWhere('slug','like',"%$q%")
                      ->orWhere('email','like',"%$q%")
                      ->orWhere('org','like',"%$q%");
                });
            })
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.vcards.index', compact('vcards','q'));
    }

    public function create()
    {
        $v = new Vcard(['active' => true]);
        return view('admin.vcards.form', ['v' => $v, 'mode'=>'create']);
    }

    public function store(StoreVcardRequest $req)
    {
        $data = $req->validated();
        // normalisasi website_url (hilangkan http:// agar tampilan konsisten)
        if (!empty($data['website_url'])) {
            $data['website_url'] = preg_replace('~^https?://~i','', $data['website_url']);
        }

        // upload foto
        if ($req->hasFile('photo')) {
            $file = $req->file('photo');
            $name = Str::slug($data['slug']).'.'.$file->getClientOriginalExtension();
            $data['photo_path'] = $file->storeAs('vcards', $name, 'public');
        }

        $data['active'] = (bool)($data['active'] ?? false);
        Vcard::create($data);

        return redirect()->route('admin.vcards.index')->with('ok','Vcard created.');
    }

    public function edit(Vcard $vcard)
    {
        return view('admin.vcards.form', ['v' => $vcard, 'mode'=>'edit']);
    }

    public function update(UpdateVcardRequest $req, Vcard $vcard)
    {
        $data = $req->validated();
        if (!empty($data['website_url'])) {
            $data['website_url'] = preg_replace('~^https?://~i','', $data['website_url']);
        }

        // ganti foto (hapus lama)
        if ($req->hasFile('photo')) {
            if ($vcard->photo_path && Storage::disk('public')->exists($vcard->photo_path)) {
                Storage::disk('public')->delete($vcard->photo_path);
            }
            $file = $req->file('photo');
            $name = Str::slug($data['slug']).'.'.$file->getClientOriginalExtension();
            $data['photo_path'] = $file->storeAs('vcards', $name, 'public');
        }

        $data['active'] = (bool)($data['active'] ?? false);
        $vcard->update($data);

        return redirect()->route('admin.vcards.index')->with('ok','Vcard updated.');
    }

    public function destroy(Vcard $vcard)
    {
        if ($vcard->photo_path && Storage::disk('public')->exists($vcard->photo_path)) {
            Storage::disk('public')->delete($vcard->photo_path);
        }
        $vcard->delete();
        return back()->with('ok','Vcard deleted.');
    }
}

