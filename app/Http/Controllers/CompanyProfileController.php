<?php
namespace App\Http\Controllers;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class CompanyProfileController extends Controller {
 public function index(){ $profiles=CompanyProfile::latest()->paginate(10); return view('admin.company_profiles.index',compact('profiles')); }
 public function create(){ return view('admin.company_profiles.create'); }
 public function store(Request $request){
  $data=$request->validate(['name'=>'required|string|max:255','tagline'=>'nullable|string|max:255','description'=>'required|string','address'=>'nullable|string','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:255','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
  if($request->hasFile('logo')) $data['logo']=$request->file('logo')->store('company','public');
  CompanyProfile::create($data); return redirect()->route('admin.company-profiles.index')->with('success','Profil perusahaan ditambahkan.');
 }
 public function edit(CompanyProfile $companyProfile){ return view('admin.company_profiles.edit',['profile'=>$companyProfile]); }
 public function update(Request $request, CompanyProfile $companyProfile){
  $data=$request->validate(['name'=>'required|string|max:255','tagline'=>'nullable|string|max:255','description'=>'required|string','address'=>'nullable|string','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:255','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
  if($request->hasFile('logo')) { if($companyProfile->logo) Storage::disk('public')->delete($companyProfile->logo); $data['logo']=$request->file('logo')->store('company','public'); }
  $companyProfile->update($data); return redirect()->route('admin.company-profiles.index')->with('success','Profil diperbarui.');
 }
 public function destroy(CompanyProfile $companyProfile){ if($companyProfile->logo) Storage::disk('public')->delete($companyProfile->logo); $companyProfile->delete(); return back()->with('success','Profil dihapus.'); }
}
