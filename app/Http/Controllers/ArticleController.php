<?php
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class ArticleController extends Controller {
 public function index(){ $articles=Article::latest()->paginate(10); return view('admin.articles.index',compact('articles')); }
 public function create(){ return view('admin.articles.create'); }
 public function store(Request $request){
  $data=$request->validate(['title'=>'required|string|max:255','slug'=>'nullable|string|max:255|unique:articles,slug','content'=>'required|string','status'=>'required|in:Draft,Published','published_at'=>'nullable|date','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
  $data['slug']=Str::slug($data['slug'] ?: $data['title']);
  if(Article::where('slug',$data['slug'])->exists()) return back()->withInput()->withErrors(['slug'=>'Slug sudah digunakan.']);
  if($request->hasFile('image')) $data['image']=$request->file('image')->store('articles','public');
  Article::create($data); return redirect()->route('admin.articles.index')->with('success','Artikel ditambahkan.');
 }
 public function edit(Article $article){ return view('admin.articles.edit',compact('article')); }
 public function update(Request $request, Article $article){
  $data=$request->validate(['title'=>'required|string|max:255','slug'=>'nullable|string|max:255|unique:articles,slug,'.$article->id,'content'=>'required|string','status'=>'required|in:Draft,Published','published_at'=>'nullable|date','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
  $data['slug']=Str::slug($data['slug'] ?: $data['title']);
  if($request->hasFile('image')) { if($article->image) Storage::disk('public')->delete($article->image); $data['image']=$request->file('image')->store('articles','public'); }
  $article->update($data); return redirect()->route('admin.articles.index')->with('success','Artikel diperbarui.');
 }
 public function destroy(Article $article){ if($article->image) Storage::disk('public')->delete($article->image); $article->delete(); return back()->with('success','Artikel dihapus.'); }
}
