<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CertificateController extends Controller
{
    public function index()
    {
        return $this->render();
    }

    public function edit($id)
    {
        $edit = DB::table('certificates')->find($id);
        abort_if(! $edit, 404);
        return $this->render($edit);
    }

    public function store(Request $r)
    {
        $d = $this->validated($r);
        $row = $this->row($r, $d);
        DB::table('certificates')->insert($row + [
            'sort_order' => Portfolio::nextOrder('certificates', 'certificate_category_id', $row['certificate_category_id']),
            'created_at' => now(),
        ]);
        return redirect()->route('admin.certificates')->with('ok', 'Sertifikat ditambahkan.');
    }

    public function update(Request $r, $id)
    {
        abort_if(! DB::table('certificates')->where('id', $id)->exists(), 404);
        DB::table('certificates')->where('id', $id)->update($this->row($r, $this->validated($r)));
        return redirect()->route('admin.certificates')->with('ok', 'Sertifikat diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('certificates')->where('id', $id)->delete(); // file gambar tidak dihapus
        return redirect()->route('admin.certificates')->with('ok', 'Sertifikat dihapus.');
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('certificate_categories')->insert($d + [
            'sort_order' => Portfolio::nextOrder('certificate_categories'), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $r, $id)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('certificate_categories')->where('id', $id)->update($d + ['updated_at' => now()]);
        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroyCategory($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('certificates')->where('certificate_category_id', $id)->update(['certificate_category_id' => null]);
            DB::table('certificate_categories')->where('id', $id)->delete();
        });
        return redirect()->route('admin.certificates')->with('ok', 'Kategori dihapus. Sertifikatnya tetap ada tanpa kategori.');
    }

    private function render($edit = null)
    {
        $cats = DB::table('certificate_categories')->orderBy('sort_order')->get();
        foreach ($cats as $c) {
            $c->items = DB::table('certificates')->where('certificate_category_id', $c->id)->orderBy('sort_order')->get();
        }
        $uncat = DB::table('certificates')->whereNull('certificate_category_id')->orderBy('sort_order')->get();
        return view('admin.certificates', compact('cats', 'uncat', 'edit'));
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'title' => 'required|string|max:255',
            'certificate_category_id' => 'nullable|exists:certificate_categories,id',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|between:1990,2100',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:4096',
        ]);
    }

    private function row(Request $r, array $d): array
    {
        $row = [
            'title' => $d['title'], 'certificate_category_id' => $d['certificate_category_id'] ?? null,
            'issuer' => $d['issuer'], 'year' => $d['year'],
            'credential_url' => $d['credential_url'] ?? null, 'updated_at' => now(),
        ];
        if ($r->hasFile('image')) {
            $row['image_path'] = Portfolio::upload($r->file('image'), 'images/certificates');
        }
        return $row;
    }
}
