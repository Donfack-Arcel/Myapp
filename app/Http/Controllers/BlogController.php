<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
class BlogController extends Controller
{
    public function readCategories(){
        $categories = Category::all();
        return view('blog.create', compact('categories'));
    }

    public function createArticle(Request $request){
        try{
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'category' => 'required|string|max:255',
                'image' => 'nullable|mimes:png,jpg,svg,jpeg|max:2048',
            ]);


            $category = Category::firstOrCreate(
                ['name' => $validatedData['category']]
            );

            $validatedData['category_id'] = $category->id;

            if($request->hasFile('image')){
                $imageName = time().'.'.$request->image->extension();
                $request->image->move(public_path('image'), $imageName);
                $validatedData['image'] = 'image/'.$imageName;
            }else{
                $validatedData['image'] = null;
            }
            // Vérifiez ce qui est envoyé à la base de données
            Log::info('Données à insérer : ', $validatedData);

            $validatedData['author_id'] = Auth::id();

            Article::create($validatedData);
            dd(route('dashboard'));
            return  redirect()->route('dashboard')->with('success', 'Votre article a ete bien creer avec sucess');

            } catch (\Exception $e) {
            Log::error('Erreur : ' . $e->getMessage());
            return back()->with('error', 'Erreur : ' . $e->getMessage())->withInput();
        }

    }

    public function dashBoardArticle():View{
        $article = Article::where('author_id', Auth::id())->get();
        return view('dashboard',['article' => $article]);
    }


}
